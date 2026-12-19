#!/usr/bin/env python3
"""
TG Member Transfer Tool v3
Multi-Account | Auto-Switch | Auto-Delete | Fast-Cache | Stop Button | Per-Account Limit
"""

from fastapi import FastAPI, BackgroundTasks, HTTPException # type: ignore
from fastapi.middleware.cors import CORSMiddleware # type: ignore
from fastapi.responses import HTMLResponse, FileResponse # type: ignore
from pydantic import BaseModel # type: ignore
from telethon import TelegramClient # type: ignore
from telethon.tl.functions.channels import InviteToChannelRequest, JoinChannelRequest # type: ignore
from telethon.tl.functions.messages import ImportChatInviteRequest # type: ignore
from telethon.errors import ( # type: ignore
    FloodWaitError, UserPrivacyRestrictedError, UserNotMutualContactError,
    PeerFloodError, UserBannedInChannelError, ChatAdminRequiredError,
    UserAlreadyParticipantError,
)
import asyncio, json, os, csv, uuid, logging, hashlib
from datetime import datetime
from typing import Optional

logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = FastAPI(title="TG Transfer v2")
app.add_middleware(CORSMiddleware, allow_origins=["*"], allow_methods=["*"], allow_headers=["*"])

# ─── License gate ────────────────────────────────────────────────
import license_manager as _lm
from fastapi import Request # type: ignore
from fastapi.responses import JSONResponse # type: ignore

# Endpoints that work WITHOUT a valid license (so the user can activate)
LICENSE_FREE_PATHS = {"/", "/health", "/assets", "/license/status", "/license/activate", "/license/hwid"}

@app.middleware("http")
async def license_gate(request: Request, call_next):
    path = request.url.path
    # Allow free paths and any asset/static path
    if path in LICENSE_FREE_PATHS or path.startswith("/assets"):
        return await call_next(request)
    # Everything else requires a valid license
    status = _lm.check_current()
    if not status.get("valid"):
        return JSONResponse(status_code=403, content={
            "detail": "LICENSE_REQUIRED",
            "reason": status.get("reason", "គ្មាន License"),
            "hwid": status.get("hwid", ""),
        })
    return await call_next(request)

@app.get("/license/hwid")
async def license_hwid():
    return {"hwid": _lm.get_hwid()}

@app.get("/license/status")
async def license_status():
    return _lm.check_current()

@app.post("/license/activate")
async def license_activate(data: dict):
    key = (data.get("key") or "").strip()
    if not key:
        raise HTTPException(status_code=400, detail="សូមបញ្ចូល License key")
    res = _lm.verify_key(key)
    if res.get("valid"):
        _lm.save_license(key)
        return {"activated": True, **res, "hwid": _lm.get_hwid()}
    raise HTTPException(status_code=400, detail=res.get("reason", "License មិនត្រឹមត្រូវ"))

SESSIONS_DIR = "sessions"
EXPORTS_DIR  = "../exports"
for d in [SESSIONS_DIR, EXPORTS_DIR]:
    os.makedirs(d, exist_ok=True)

# ─── Auto API credential pool ───────────────────────────────────
DEFAULT_API_POOL = [
    {"api_id": 2040,     "api_hash": "b18441a1ff607e10a989891a5462e627"},  # Telegram Desktop
    {"api_id": 17349,    "api_hash": "344583e45741c457fe1862106095a5eb"},  # Telegram Android
    {"api_id": 611335,   "api_hash": "d524b414d21f4d37f08684c1df41ac9c"},  # Telegram iOS
]

def load_api_pool():
    path = os.path.join(os.path.dirname(__file__), "api_pool.json")
    if os.path.exists(path):
        try:
            with open(path) as f:
                pool = json.load(f)
            if isinstance(pool, list) and pool:
                cleaned = []
                for item in pool:
                    if "api_id" in item and "api_hash" in item:
                        cleaned.append({"api_id": int(item["api_id"]), "api_hash": str(item["api_hash"])})
                if cleaned:
                    return cleaned
        except Exception as e:
            logger.warning(f"api_pool.json invalid, using defaults: {e}")
    return DEFAULT_API_POOL

def assign_api_for_phone(phone: str):
    pool = load_api_pool()
    digits = "".join(ch for ch in phone if ch.isdigit()) or "0"
    idx = int(digits) % len(pool)
    chosen = pool[idx]
    return chosen["api_id"], chosen["api_hash"]

# ─── In-memory stores ───────────────────────────────────────────
clients: dict = {}       # session_id → {client, phone, api_id, api_hash}
active_jobs: dict = {}   # job_id → job state
stop_flags: dict = {}    # job_id → bool (true = hard stop)
pause_flags: dict = {}   # job_id → bool (true = pause, can resume)
job_contexts: dict = {}  # job_id → resume context

# ─── Models ─────────────────────────────────────────────────────
class AuthRequest(BaseModel):
    phone: str
    api_id: Optional[int] = None
    api_hash: Optional[str] = None

class OTPRequest(BaseModel):
    session_id: str
    code: str
    password: Optional[str] = None

class MemberItem(BaseModel):
    id: str
    username: str = ""
    first_name: str = ""

class FetchRequest(BaseModel):
    session_id: str
    source_link: str
    limit: Optional[int] = 500
    username_only: bool = False
    incremental: bool = True
    exclude_ids: Optional[list[str]] = None

class MultiTransferRequest(BaseModel):
    session_ids: list[str]
    source_link: str
    target_link: str
    members: list[MemberItem]
    batch_size: int = 5
    delay_seconds: int = 30
    limit_per_account: int = 50
    username_only: bool = False
    auto_join: bool = True
    auto_join_target: bool = True
    join_delay: int = 10

# ─── Helpers ────────────────────────────────────────────────────
def save_meta(session_id, data):
    path = os.path.join(SESSIONS_DIR, f"{session_id}_meta.json")
    with open(path, "w") as f:
        json.dump(data, f)

def load_meta(session_id):
    path = os.path.join(SESSIONS_DIR, f"{session_id}_meta.json")
    if os.path.exists(path):
        with open(path) as f:
            return json.load(f)
    return {}

def list_saved_sessions():
    sessions = []
    for fname in os.listdir(SESSIONS_DIR):
        if fname.endswith("_meta.json"):
            sid = fname.replace("_meta.json", "")
            meta = load_meta(sid)
            session_file = os.path.join(SESSIONS_DIR, f"{sid}.session")
            sessions.append({
                "session_id": sid,
                "phone": meta.get("phone", "Unknown"),
                "api_id": meta.get("api_id", ""),
                "has_session": os.path.exists(session_file),
                "connected": sid in clients,
            })
    return sorted(sessions, key=lambda x: x["phone"])

async def _auto_delete_account(sid: str):
    """Helper សម្រាប់លុបគណនីចេញពីម៉ាស៊ីនទាំងស្រុងពេលរកឃើញថាខូច (Banned, Frozen, Dead)"""
    if sid in clients:
        try:
            # 🚀 ប្រើ await ដើម្បីរង់ចាំឱ្យវាផ្តាច់ និងដោះសោឯកសារ SQLite ទាំងស្រុង
            await clients[sid]["client"].disconnect() 
        except:
            pass
        del clients[sid]
    
    # ឥឡូវអាចលុបបានហើយ ព្រោះ File លែងជាប់ Lock
    for ext in [".session", ".session-journal", "_meta.json"]:
        path = os.path.join(SESSIONS_DIR, sid + ext)
        if os.path.exists(path):
            try:
                os.remove(path)
            except:
                pass

# ─── Fetched-history ─────────────────────────────────────────────
FETCHED_DIR = os.path.join(SESSIONS_DIR, "_fetched")
os.makedirs(FETCHED_DIR, exist_ok=True)

def _source_key(source_link: str) -> str:
    return hashlib.md5(source_link.strip().lower().encode()).hexdigest()[:16]

def load_fetched_ids(source_link: str) -> set:
    path = os.path.join(FETCHED_DIR, f"{_source_key(source_link)}.json")
    if os.path.exists(path):
        try:
            with open(path) as f:
                return set(json.load(f))
        except Exception:
            return set()
    return set()

def save_fetched_ids(source_link: str, ids: set):
    path = os.path.join(FETCHED_DIR, f"{_source_key(source_link)}.json")
    try:
        with open(path, "w") as f:
            json.dump(sorted(ids), f)
    except Exception as e:
        logger.warning(f"Could not save fetched history: {e}")

def reset_fetched_ids(source_link: str):
    path = os.path.join(FETCHED_DIR, f"{_source_key(source_link)}.json")
    if os.path.exists(path):
        os.remove(path)

# ─── Auth endpoints ──────────────────────────────────────────────
@app.get("/", response_class=HTMLResponse)
async def root():
    fe = os.path.join(os.path.dirname(__file__), "..", "index.php")
    if os.path.exists(fe):
        with open(fe, encoding="utf-8") as f:
            return HTMLResponse(f.read())
    return HTMLResponse("<h1>index.php not found</h1>", status_code=404)

@app.get("/health")
async def health():
    return {"status": "ok", "version": "2.0"}

@app.get("/assets/{filename}")
async def serve_asset(filename: str):
    path = os.path.join(os.path.dirname(__file__), "..", "assets", filename)
    if os.path.exists(path):
        return FileResponse(path)
    raise HTTPException(status_code=404, detail="asset not found")

@app.post("/auth/start")
async def auth_start(req: AuthRequest):
    api_id = req.api_id
    api_hash = req.api_hash
    if not api_id or not api_hash:
        api_id, api_hash = assign_api_for_phone(req.phone)
        logger.info(f"Auto-assigned API id={api_id} for phone {req.phone}")

    session_id = str(uuid.uuid4())[:8]
    session_path = os.path.join(SESSIONS_DIR, session_id)
    client = TelegramClient(session_path, api_id, api_hash)
    await client.connect()
    try:
        result = await client.send_code_request(req.phone)
        clients[session_id] = {
            "client": client,
            "phone": req.phone,
            "phone_code_hash": result.phone_code_hash,
            "api_id": api_id,
            "api_hash": api_hash,
        }
        save_meta(session_id, {"api_id": api_id, "api_hash": api_hash, "phone": req.phone})
        return {"session_id": session_id, "message": "OTP sent", "api_id": api_id}
    except Exception as e:
        await client.disconnect()
        raise HTTPException(status_code=400, detail=str(e))

@app.post("/auth/verify")
async def auth_verify(req: OTPRequest):
    if req.session_id not in clients:
        raise HTTPException(status_code=404, detail="Session not found")
    info = clients[req.session_id]
    client = info["client"]
    try:
        await client.sign_in(phone=info["phone"], code=req.code, phone_code_hash=info["phone_code_hash"])
        return {"status": "success"}
    except Exception as e:
        if req.password and ("two" in str(e).lower() or "password" in str(e).lower()):
            try:
                await client.sign_in(password=req.password)
                return {"status": "success"}
            except Exception as e2:
                raise HTTPException(status_code=400, detail=str(e2))
        raise HTTPException(status_code=400, detail=str(e))

def _classify_connect_error(err: str) -> str:
    e = err.lower()
    if "key is not registered" in e or "authkeyunregistered" in e or "auth_key" in e:
        return "API_MISMATCH: API ID/Hash មិនត្រូវនឹង session (meta.json ខុស ឬ account logout)"
    if "unauthorized" in e or "not authorized" in e:
        return "EXPIRED: session ផុតកំណត់/logout — ត្រូវ login ឡើងវិញ"
    if "phone_number_banned" in e or "banned" in e or "deactivated" in e:
        return "BANNED: account ត្រូវ Telegram ban/deactivate"
    if "database is locked" in e or "locked" in e:
        return "LOCKED: session file កំពុងប្រើដោយ process ផ្សេង (បិទ Tool ចាស់ជាមុន)"
    if "connection" in e or "timeout" in e or "network" in e or "connect" in e:
        return "NETWORK: ភ្ជាប់ Telegram មិនបាន (network/proxy/firewall)"
    if "migrate" in e or "datacenter" in e:
        return "DC_MIGRATE: សាកម្ដងទៀត (datacenter migration)"
    return f"ERROR: {err[:80]}"

@app.post("/auth/connect-saved")
async def connect_saved(data: dict):
    session_id = data.get("session_id")
    meta = load_meta(session_id)
    if not meta:
        raise HTTPException(status_code=404, detail="Session metadata not found (គ្មាន _meta.json)")

    session_path = os.path.join(SESSIONS_DIR, session_id)
    try:
        client = TelegramClient(session_path, meta["api_id"], meta["api_hash"])
        await client.connect()
    except Exception as e:
        raise HTTPException(status_code=400, detail=_classify_connect_error(str(e)))

    try:
        authorized = await client.is_user_authorized()
    except Exception as e:
        await client.disconnect()
        raise HTTPException(status_code=400, detail=_classify_connect_error(str(e)))

    if not authorized:
        await client.disconnect()
        raise HTTPException(status_code=401, detail="EXPIRED: session ផុតកំណត់/logout — ត្រូវ login ឡើងវិញ")

    clients[session_id] = {
        "client": client,
        "phone": meta["phone"],
        "api_id": meta["api_id"],
        "api_hash": meta["api_hash"],
    }
    return {"status": "connected", "phone": meta["phone"]}

@app.post("/auth/disconnect")
async def auth_disconnect(data: dict):
    sid = data.get("session_id")
    if sid in clients:
        try: await clients[sid]["client"].disconnect()
        except: pass
        del clients[sid]
    return {"status": "disconnected"}

@app.delete("/auth/delete")
async def auth_delete(data: dict):
    sid = data.get("session_id")
    if sid in clients:
        try: await clients[sid]["client"].disconnect()
        except: pass
        del clients[sid]
    for ext in [".session", ".session-journal", "_meta.json"]:
        path = os.path.join(SESSIONS_DIR, sid + ext)
        if os.path.exists(path):
            os.remove(path)
    return {"status": "deleted"}

# ─── Accounts list ───────────────────────────────────────────────
@app.get("/accounts")
async def get_accounts():
    return {"accounts": list_saved_sessions()}

@app.post("/accounts/connect-all")
async def connect_all_accounts():
    results = []
    summary = {"connected": 0, "already": 0, "expired": 0, "api_mismatch": 0, "banned": 0, "locked": 0, "network": 0, "other": 0}
    saved = list_saved_sessions()
    for idx, sess in enumerate(saved):
        sid = sess["session_id"]
        if sid in clients:
            results.append({"session_id": sid, "phone": sess["phone"], "status": "already_connected"})
            summary["already"] += 1
            continue
        meta = load_meta(sid)
        if not meta:
            results.append({"session_id": sid, "phone": sess.get("phone","?"), "status": "no_meta: គ្មាន _meta.json"})
            summary["other"] += 1
            continue

        connected_ok = False
        last_err = ""
        for attempt in range(3):
            try:
                session_path = os.path.join(SESSIONS_DIR, sid)
                client = TelegramClient(session_path, meta["api_id"], meta["api_hash"])
                await client.connect()
                if await client.is_user_authorized():
                    clients[sid] = {"client": client, "phone": meta["phone"], "api_id": meta["api_id"], "api_hash": meta["api_hash"]}
                    results.append({"session_id": sid, "phone": meta["phone"], "status": "connected"})
                    summary["connected"] += 1
                    connected_ok = True
                    break
                else:
                    await client.disconnect()
                    results.append({"session_id": sid, "phone": meta["phone"], "status": "expired"})
                    summary["expired"] += 1
                    connected_ok = True
                    break
            except Exception as e:
                last_err = str(e)
                el = last_err.lower()
                if any(k in el for k in ["key is not registered", "unauthorized", "banned", "deactivated", "auth_key"]):
                    break
                await asyncio.sleep(2)

        if not connected_ok:
            reason = _classify_connect_error(last_err)
            results.append({"session_id": sid, "phone": meta.get("phone","?"), "status": reason})
            tag = reason.split(":")[0].lower()
            if "api_mismatch" in tag: summary["api_mismatch"] += 1
            elif "banned" in tag: summary["banned"] += 1
            elif "locked" in tag: summary["locked"] += 1
            elif "network" in tag: summary["network"] += 1
            elif "expired" in tag: summary["expired"] += 1
            else: summary["other"] += 1

        if idx < len(saved) - 1:
            await asyncio.sleep(0.6)
    return {"results": results, "summary": summary}

@app.post("/accounts/diagnose")
async def diagnose_accounts():
    report = []
    for sess in list_saved_sessions():
        sid = sess["session_id"]
        meta = load_meta(sid)
        if not meta:
            report.append({"phone": sess.get("phone","?"), "ok": False, "reason": "គ្មាន _meta.json (copy file _meta.json មកផង)"})
            continue
        if sid in clients:
            report.append({"phone": meta["phone"], "ok": True, "reason": "connected"})
            continue
        try:
            session_path = os.path.join(SESSIONS_DIR, sid)
            client = TelegramClient(session_path, meta["api_id"], meta["api_hash"])
            await client.connect()
            ok = await client.is_user_authorized()
            await client.disconnect()
            if ok:
                report.append({"phone": meta["phone"], "ok": True, "reason": "ល្អ — អាច connect បាន"})
            else:
                report.append({"phone": meta["phone"], "ok": False, "reason": "EXPIRED: ត្រូវ login ឡើងវិញ"})
        except Exception as e:
            report.append({"phone": meta.get("phone","?"), "ok": False, "reason": _classify_connect_error(str(e))})
    ok_n = sum(1 for r in report if r["ok"])
    return {"total": len(report), "ok": ok_n, "failed": len(report) - ok_n, "report": report}

# ─── Members ─────────────────────────────────────────────────────
@app.post("/members/fetch")
async def fetch_members(req: FetchRequest):
    if req.session_id not in clients:
        raise HTTPException(status_code=404, detail="Session not connected")
    client = clients[req.session_id]["client"]
    try:
        import base64
        entity = await client.get_entity(req.source_link)

        is_broadcast = bool(getattr(entity, "broadcast", False))
        is_megagroup = bool(getattr(entity, "megagroup", False))
        kind = "channel" if is_broadcast else ("supergroup" if is_megagroup else "group")

        already = set()
        if req.incremental:
            already |= load_fetched_ids(req.source_link)
        if req.exclude_ids:
            already |= set(str(x) for x in req.exclude_ids)

        want = req.limit or 500
        members = []
        scanned = 0
        skipped_dup = 0
        skipped_nouser = 0

        try:
            async for user in client.iter_participants(entity, limit=None):
                scanned += 1
                if user.bot or user.deleted:
                    continue
                uid = str(user.id)

                if uid in already:
                    skipped_dup += 1
                    continue
                if req.username_only and not user.username:
                    skipped_nouser += 1
                    continue

                photo_b64 = ""
                try:
                    if user.photo:
                        pb = await client.download_profile_photo(user, file=bytes)
                        if pb:
                            photo_b64 = "data:image/jpeg;base64," + base64.b64encode(pb).decode()
                except Exception:
                    pass

                members.append({
                    "id": uid,
                    "username": user.username or "",
                    "first_name": user.first_name or "",
                    "last_name": user.last_name or "",
                    "phone": user.phone or "",
                    "photo": photo_b64,
                })
                if len(members) >= want:
                    break
        except Exception as ie:
            es = str(ie).lower()
            if is_broadcast and ("admin" in es or "privacy" in es or "forbidden" in es):
                raise HTTPException(status_code=400, detail=(
                    "Channel នេះត្រូវការសិទ្ធិ ADMIN ដើម្បីទាញ subscribers។ "
                    "Account ត្រូវជា admin នៃ channel នេះ ឬ channel ត្រូវបើក['Members'] visible។"))
            raise HTTPException(status_code=400, detail=str(ie))

        if req.incremental and members:
            already |= set(m["id"] for m in members)
            save_fetched_ids(req.source_link, already)

        return {
            "total": len(members),
            "members": members,
            "group_title": getattr(entity, 'title', 'Unknown'),
            "kind": kind,
            "scanned": scanned,
            "skipped_already_fetched": skipped_dup,
            "skipped_no_username": skipped_nouser,
            "total_remembered": len(already) if req.incremental else 0,
        }
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))

@app.post("/members/reset-history")
async def reset_history(req: dict):
    source = req.get("source_link", "")
    if not source:
        raise HTTPException(status_code=400, detail="source_link required")
    reset_fetched_ids(source)
    return {"status": "reset", "source_link": source}

@app.post("/members/export")
async def export_members(req: FetchRequest):
    if req.session_id not in clients:
        raise HTTPException(status_code=404, detail="Session not connected")
    client = clients[req.session_id]["client"]
    try:
        entity = await client.get_entity(req.source_link)
        members = []
        async for user in client.iter_participants(entity, limit=req.limit or 500):
            if not user.bot and not user.deleted:
                members.append({"id": str(user.id), "username": user.username or "", "first_name": user.first_name or "", "last_name": user.last_name or "", "phone": user.phone or ""})
        filename = f"members_{datetime.now().strftime('%Y%m%d_%H%M%S')}.csv"
        filepath = os.path.join(EXPORTS_DIR, filename)
        with open(filepath, "w", newline="", encoding="utf-8") as f:
            writer = csv.DictWriter(f, fieldnames=["id","username","first_name","last_name","phone"])
            writer.writeheader(); writer.writerows(members)
        return {"filename": filename, "total": len(members), "download_url": f"/download/{filename}"}
    except Exception as e:
        raise HTTPException(status_code=400, detail=str(e))

@app.get("/download/{filename}")
async def download_file(filename: str):
    filepath = os.path.join(EXPORTS_DIR, filename)
    if not os.path.exists(filepath):
        raise HTTPException(status_code=404, detail="Not found")
    return FileResponse(filepath, filename=filename, media_type="text/csv")

# ─── Transfer ────────────────────────────────────────────────────
@app.post("/transfer/start")
async def start_transfer(req: MultiTransferRequest, background_tasks: BackgroundTasks):
    if not req.session_ids:
        raise HTTPException(status_code=400, detail="No accounts selected")
    for sid in req.session_ids:
        if sid not in clients:
            raise HTTPException(status_code=400, detail=f"Account {sid} not connected")

    members = req.members
    filtered_out = 0
    if req.username_only:
        kept = [m for m in members if (m.username or "").strip()]
        filtered_out = len(members) - len(kept)
        members = kept

    if not members:
        raise HTTPException(status_code=400, detail="No members to add after filtering")

    job_id = str(uuid.uuid4())[:8]
    active_jobs[job_id] = {
        "status": "running",
        "total": len(members),
        "done": 0, "success": 0, "failed": 0, "skipped": 0,
        "current_account": req.session_ids[0] if req.session_ids else "",
        "account_index": 0,
        "account_success": 0,
        "active_accounts": list(req.session_ids),
        "flooded_accounts": [],
        "frozen_accounts": [],
        "logs": [],
        "started_at": datetime.now().isoformat(),
    }
    stop_flags[job_id] = False
    pause_flags[job_id] = False

    if filtered_out:
        active_jobs[job_id]["logs"].append({
            "time": datetime.now().strftime("%H:%M:%S"),
            "msg": f"Filter: skipped {filtered_out} members without @username",
            "level": "warning",
        })

    background_tasks.add_task(
        run_multi_transfer,
        job_id=job_id,
        session_ids=req.session_ids,
        source_link=req.source_link,
        target_link=req.target_link,
        members=members,
        batch_size=req.batch_size,
        delay=req.delay_seconds,
        limit_per_account=req.limit_per_account,
        auto_join=req.auto_join,
        auto_join_target=req.auto_join_target,
        join_delay=req.join_delay,
    )
    return {"job_id": job_id}

@app.post("/transfer/stop")
async def stop_transfer(data: dict):
    job_id = data.get("job_id")
    if job_id in stop_flags:
        stop_flags[job_id] = True
        if job_id in active_jobs:
            active_jobs[job_id]["status"] = "stopping"
    return {"status": "stop_requested"}

@app.post("/transfer/pause")
async def pause_transfer(data: dict):
    job_id = data.get("job_id")
    if job_id in pause_flags:
        pause_flags[job_id] = True
        if job_id in active_jobs:
            active_jobs[job_id]["status"] = "pausing"
    return {"status": "pause_requested"}

class ContinueRequest(BaseModel):
    job_id: str
    session_ids: Optional[list[str]] = None

@app.post("/transfer/continue")
async def continue_transfer(req: ContinueRequest, background_tasks: BackgroundTasks):
    job_id = req.job_id
    if job_id not in job_contexts:
        raise HTTPException(status_code=404, detail="No paused job context found")

    ctx = job_contexts[job_id]
    job = active_jobs[job_id]

    if req.session_ids:
        new_sids = [s for s in req.session_ids if s in clients]
        if new_sids:
            existing_sids = set(ctx["active_pool"]) | set(ctx["flooded_pool"].keys())
            for sid in new_sids:
                if sid not in existing_sids:
                    ctx["active_pool"].append(sid)
                    ctx["acc_success"][sid] = 0
                    ctx["session_ids"].append(sid)

    ctx["active_pool"] = [s for s in ctx["active_pool"] if s in clients]

    pause_flags[job_id] = False
    stop_flags[job_id] = False
    job["status"] = "running"

    background_tasks.add_task(resume_multi_transfer, job_id=job_id)
    return {"status": "resumed", "remaining": len(ctx["remaining_members"])}

@app.get("/transfer/status/{job_id}")
async def transfer_status(job_id: str):
    if job_id not in active_jobs:
        raise HTTPException(status_code=404, detail="Job not found")
    return active_jobs[job_id]

@app.get("/transfer/history")
async def transfer_history():
    return {"jobs": [{"job_id": jid, **{k:v for k,v in job.items() if k != "logs"}} for jid, job in active_jobs.items()]}

# ─── Background transfer engine ────────────────────────────────────

def get_phone(sid):
    return clients.get(sid, {}).get("phone", sid[-6:])

async def join_source_group(client_obj, source_link):
    from telethon.tl.functions.messages import ImportChatInviteRequest as _ImportInvite # type: ignore
    link = (source_link or "").strip()

    try:
        invite_hash = None
        low = link.lower()
        if "joinchat/" in low:
            invite_hash = link.split("joinchat/", 1)[1].split("/")[0].split("?")[0]
        elif "t.me/+" in low:
            invite_hash = link.split("t.me/+", 1)[1].split("/")[0].split("?")[0]
        elif link.startswith("+"):
            invite_hash = link[1:]

        if invite_hash:
            try:
                res = await client_obj(_ImportInvite(invite_hash))
                ent = None
                if getattr(res, "chats", None):
                    ent = res.chats[0]
                if ent is not None:
                    return ("joined", "private invite")
                return ("pending", "request sent (admin approval)")
            except UserAlreadyParticipantError:
                return ("already", "")
            except Exception as e:
                em = str(e).lower()
                if "already" in em or "participant" in em:
                    return ("already", "")
                if "request" in em or "approve" in em or "pending" in em:
                    return ("pending", "admin approval needed")
                if "flood" in em:
                    raise
                if "expired" in em or "invalid" in em or "hash_invalid" in em:
                    return ("error", "invite link expired/invalid")

        entity = await client_obj.get_entity(link)

        try:
            me = await client_obj.get_me()
            from telethon.tl.functions.channels import GetParticipantRequest # type: ignore
            await client_obj(GetParticipantRequest(entity, me.id))
            return ("already", "")
        except Exception:
            pass

        try:
            res = await client_obj(JoinChannelRequest(entity))
            joined = False
            try:
                me = await client_obj.get_me()
                from telethon.tl.functions.channels import GetParticipantRequest # type: ignore
                await client_obj(GetParticipantRequest(entity, me.id))
                joined = True
            except Exception:
                joined = bool(getattr(res, "chats", None))
            if joined:
                return ("joined", "public")
            return ("pending", "join request sent (admin approval)")
        except UserAlreadyParticipantError:
            return ("already", "")
        except Exception as e:
            em = str(e).lower()
            if "already" in em or "participant" in em:
                return ("already", "")
            if "request" in em or "approve" in em or "pending" in em:
                return ("pending", "admin approval needed")
            if "private" in em or "invalid" in em:
                return ("error", "group private/invalid — ត្រូវ invite link")
            raise
    except FloodWaitError as e:
        return ("flood", f"{e.seconds}s")
    except Exception as e:
        return ("error", str(e)[:60])

def update_job_account(job, active_pool, flooded_pool, session_ids):
    if active_pool:
        sid = active_pool[0]
        job["current_account"] = sid
        try: job["account_index"] = session_ids.index(sid)
        except: pass
    job["flooded_accounts"] = list(flooded_pool.keys())
    job["active_accounts"] = active_pool[:]

async def run_multi_transfer(job_id, session_ids, source_link, target_link, members, batch_size, delay, limit_per_account, auto_join=True, auto_join_target=True, join_delay=10):
    job = active_jobs[job_id]

    def log(msg, level="info"):
        entry = {"time": datetime.now().strftime("%H:%M:%S"), "msg": msg, "level": level}
        job["logs"].append(entry)
        if len(job["logs"]) > 300:
            job["logs"] = job["logs"][-300:]

    active_pool = list(session_ids)
    flooded_pool = {}
    frozen_pool = {}
    acc_success = {sid: 0 for sid in session_ids}

    existing_ids = set()
    for sid in list(active_pool):
        try:
            c0 = clients[sid]["client"]
            tgt0 = await c0.get_entity(target_link)
            log(f"Checking existing members in target via {get_phone(sid)}...")
            async for u in c0.iter_participants(tgt0, limit=5000):
                existing_ids.add(str(u.id))
            log(f"Target: {getattr(tgt0,'title',target_link)} — {len(existing_ids)} already inside")
            break
        except Exception as ex:
            es = str(ex)
            if "frozen" in es.lower() or "FROZEN" in es:
                log(f"Pre-check: {get_phone(sid)} is FROZEN, trying next account...", "warning")
                continue
            log(f"Pre-check skipped: {es[:50]}", "warning")
            break

    if source_link and auto_join:
        log(f"Auto-join: accounts joining source group (delay {join_delay}s between each)...")
        joined_count = 0
        for sid in list(active_pool):
            cobj = clients.get(sid, {}).get("client")
            if not cobj:
                continue
            status, detail = await join_source_group(cobj, source_link)
            if status == "joined":
                joined_count += 1
                log(f"JOINED source: {get_phone(sid)} ({detail})")
                await asyncio.sleep(max(0, join_delay))
            elif status == "already":
                log(f"Already in source: {get_phone(sid)}")
            elif status == "pending":
                log(f"⏳ PENDING source: {get_phone(sid)} — {detail}", "warning")
                await asyncio.sleep(max(0, join_delay))
            elif status == "flood":
                log(f"JOIN FLOODWAIT {detail}: {get_phone(sid)}", "warning")
            else:
                # លុបគណនីចោលភ្លាមរាល់ពេល Join មិនបាន ឬរកឈ្មោះ Group មិនឃើញ
                log(f"💀 គណនីខូចពេល Join Source: {get_phone(sid)} ({detail}) -> Auto-Delete", "error")
                if sid in active_pool: active_pool.remove(sid)
                await _auto_delete_account(sid)

    if target_link and auto_join_target:
        log(f"Auto-join: accounts joining TARGET group (delay {join_delay}s between each)...")
        tjoined = 0
        for sid in list(active_pool):
            cobj = clients.get(sid, {}).get("client")
            if not cobj:
                continue
            status, detail = await join_source_group(cobj, target_link)
            if status == "joined":
                tjoined += 1
                log(f"JOINED target: {get_phone(sid)} ({detail})")
                await asyncio.sleep(max(0, join_delay))
            elif status == "already":
                log(f"Already in target: {get_phone(sid)}")
            elif status == "pending":
                log(f"⏳ PENDING target: {get_phone(sid)} — {detail}", "warning")
                await asyncio.sleep(max(0, join_delay))
            elif status == "flood":
                log(f"JOIN TARGET FLOODWAIT {detail}: {get_phone(sid)}", "warning")
            else:
                # 🚀 លុបគណនីចោលភ្លាមរាល់ពេល Join មិនបាន ឬរកឈ្មោះ Group មិនឃើញ
                log(f"💀 គណនីខូចពេល Join Target: {get_phone(sid)} ({detail}) -> Auto-Delete", "error")
                if sid in active_pool: active_pool.remove(sid)
                await _auto_delete_account(sid)

    source_entities = {}
    if source_link:
        for sid in list(active_pool):
            try:
                cobj = clients[sid]["client"]
                try: is_auth = await cobj.is_user_authorized()
                except: is_auth = False
                if not is_auth:
                    if sid in active_pool: active_pool.remove(sid)
                    frozen_pool[sid] = "dead_session_precheck"
                    job["frozen_accounts"] = list(frozen_pool.keys())
                    log(f"💀 BROKEN SESSION (pre-check): {get_phone(sid)} -> ដក​ចេញ!", "error")
                    await _auto_delete_account(sid)
                    continue
                
                src_ent = await cobj.get_entity(source_link)
                emap = {}
                target_uids = set(str(m.id) for m in members)
                
                async for p in cobj.iter_participants(src_ent, limit=None):
                    uid_str = str(p.id)
                    if uid_str in target_uids:
                        emap[uid_str] = p
                    if len(emap) >= len(target_uids):
                        break
                        
                source_entities[sid] = emap
                log(f"Cached {len(emap)} source members for {get_phone(sid)}")
            except Exception as ex:
                source_entities[sid] = {}
                es = str(ex)
                el = es.lower()
                if ("key is not registered" in el or "authkeyunregistered" in el
                        or "auth_key" in el or "unauthorized" in el or "not authorized" in el
                        or "session_password_needed" in el):
                    if sid in active_pool: active_pool.remove(sid)
                    frozen_pool[sid] = "dead_session"
                    job["frozen_accounts"] = list(frozen_pool.keys())
                    log(f"💀 SESSION ខូច: {get_phone(sid)}  -> ដក​ចេញ!", "error")
                    await _auto_delete_account(sid)
                elif "frozen" in el or "FROZEN" in es:
                    if sid in active_pool: active_pool.remove(sid)
                    frozen_pool[sid] = "frozen"
                    job["frozen_accounts"] = list(frozen_pool.keys())
                    log(f"❄️ FROZEN: {get_phone(sid)} -> ដក​ចេញ!", "error")
                    await _auto_delete_account(sid)
                elif "deactivated" in el or "banned" in el:
                    if sid in active_pool: active_pool.remove(sid)
                    frozen_pool[sid] = "banned"
                    job["frozen_accounts"] = list(frozen_pool.keys())
                    log(f"🚫 BANNED/DEACTIVATED: {get_phone(sid)} -> ដក​ចេញ!", "error")
                    await _auto_delete_account(sid)
                else:
                    if sid in active_pool: active_pool.remove(sid)
                    frozen_pool[sid] = f"source_restricted: {es[:30]}"
                    job["frozen_accounts"] = list(frozen_pool.keys())
                    log(f"🚫 គណនី {get_phone(sid)} មិនអាច Cache សមាជិកបានទេ: {es[:50]} -> Auto-Delete!", "error")
                    await _auto_delete_account(sid)

    update_job_account(job, active_pool, flooded_pool, session_ids)

    ctx = {
        "session_ids": list(session_ids),
        "source_link": source_link,
        "target_link": target_link,
        "auto_join": auto_join,
        "auto_join_target": auto_join_target,
        "join_delay": join_delay,
        "remaining_members": list(members),
        "batch_size": batch_size,
        "delay": delay,
        "limit_per_account": limit_per_account,
        "active_pool": active_pool,
        "flooded_pool": flooded_pool,
        "frozen_pool": frozen_pool,
        "acc_success": acc_success,
        "existing_ids": existing_ids,
        "source_entities": source_entities,
    }
    job_contexts[job_id] = ctx
    await _transfer_loop(job_id)

async def resume_multi_transfer(job_id):
    job = active_jobs[job_id]
    job["logs"].append({"time": datetime.now().strftime("%H:%M:%S"), "msg": "RESUMED transfer", "level": "info"})
    await _transfer_loop(job_id)

async def _transfer_loop(job_id):
    job = active_jobs[job_id]
    ctx = job_contexts[job_id]

    session_ids        = ctx["session_ids"]
    source_link        = ctx.get("source_link", "")
    target_link        = ctx["target_link"]
    remaining          = ctx["remaining_members"]
    batch_size         = ctx["batch_size"]
    delay              = ctx["delay"]
    limit_per_account  = ctx["limit_per_account"]
    active_pool        = ctx["active_pool"]
    flooded_pool       = ctx["flooded_pool"]
    frozen_pool        = ctx.setdefault("frozen_pool", {})
    acc_success        = ctx["acc_success"]
    existing_ids       = ctx["existing_ids"]
    source_entities    = ctx.setdefault("source_entities", {})

    async def ensure_source_map(sid):
        if sid in source_entities and source_entities[sid]:
            return source_entities[sid]
        if not source_link:
            source_entities[sid] = {}
            return source_entities[sid]
        try:
            cobj = clients[sid]["client"]
            if ctx.get("auto_join", True):
                status, detail = await join_source_group(cobj, source_link)
                if status == "joined":
                    log(f"JOINED source: {get_phone(sid)} ({detail})")
                    await asyncio.sleep(max(0, ctx.get("join_delay", 10)))
                elif status not in ["already", "pending", "flood"]:
                    el = detail.lower()
                    if any(k in el for k in ["banned", "deactivated", "frozen", "unauthorized", "authkey", "not registered"]):
                        log(f"💀 គណនីខូចពេល Join Source: {get_phone(sid)} ({detail}) -> Auto-Delete", "error")
                        if sid in active_pool: active_pool.remove(sid)
                        await _auto_delete_account(sid)
                        return {}
            
            if ctx.get("auto_join_target", True) and target_link:
                ts, td = await join_source_group(cobj, target_link)
                if ts == "joined":
                    log(f"JOINED target: {get_phone(sid)} ({td})")
                    await asyncio.sleep(max(0, ctx.get("join_delay", 10)))
                elif ts not in ["already", "pending", "flood"]:
                    el = td.lower()
                    if any(k in el for k in ["banned", "deactivated", "frozen", "unauthorized", "authkey", "not registered"]):
                        log(f"💀 គណនីខូចពេល Join Target: {get_phone(sid)} ({td}) -> Auto-Delete", "error")
                        if sid in active_pool: active_pool.remove(sid)
                        await _auto_delete_account(sid)
                        return {}

            src_ent = await cobj.get_entity(source_link)
            emap = {}
            target_uids = set(str(m.id) for m in remaining)
            
            async for p in cobj.iter_participants(src_ent, limit=None):
                uid_str = str(p.id)
                if uid_str in target_uids:
                    emap[uid_str] = p
                if len(emap) >= len(target_uids):
                    break
                    
            source_entities[sid] = emap
            log(f"Cached {len(emap)} source members for {get_phone(sid)}")
        except Exception as ex:
            source_entities[sid] = {}
            es = str(ex)
            # 🚀 លុបគណនីចោលភ្លាមរាល់ពេល Cache សមាជិកមិនបាន (រួមទាំង No user has...)
            if sid in active_pool: active_pool.remove(sid)
            frozen_pool[sid] = f"restricted: {es[:30]}"
            update_job_account(job, active_pool, flooded_pool, session_ids)
            log(f"🚫 គណនីខូចពេលទាញទិន្នន័យ (Cache): {get_phone(sid)} ({es[:40]}) -> Auto-Delete!", "error")
            await _auto_delete_account(sid)
            
        return source_entities.get(sid, {})

    def log(msg, level="info"):
        entry = {"time": datetime.now().strftime("%H:%M:%S"), "msg": msg, "level": level}
        job["logs"].append(entry)
        if len(job["logs"]) > 300:
            job["logs"] = job["logs"][-300:]

    async def restore_flooded():
        now = datetime.now().timestamp()
        restored = [s for s, t in list(flooded_pool.items()) if now >= t]
        for sid in restored:
            del flooded_pool[sid]
            entry = clients.get(sid)
            connected = False
            if entry:
                try: connected = entry["client"].is_connected()
                except: connected = False
            if connected and sid not in active_pool:
                active_pool.append(sid)
                acc_success[sid] = 0
                log(f"RESTORED: {get_phone(sid)}", "warning")
                update_job_account(job, active_pool, flooded_pool, session_ids)

    def sync_connected_accounts():
        nonlocal active_pool
        before = list(active_pool)
        still_active = []
        for sid in active_pool:
            entry = clients.get(sid)
            if not entry: continue
            client_obj = entry.get("client")
            try:
                if client_obj and client_obj.is_connected(): still_active.append(sid)
            except: pass
        active_pool[:] = still_active
        removed = [s for s in before if s not in active_pool]
        for sid in removed:
            log(f"DISCONNECTED: {get_phone(sid)} -> removed from pool", "error")
            # You can also apply _auto_delete_account(sid) here if you want disconnects to be auto-deleted. 
            # Leaving as simple remove from pool as per original design for transient disconnects.
        if removed:
            update_job_account(job, active_pool, flooded_pool, session_ids)

    update_job_account(job, active_pool, flooded_pool, session_ids)

    try:
        while remaining:
            if stop_flags.get(job_id):
                log("Stopped by user.", "warning")
                job["status"] = "stopped"
                ctx["remaining_members"] = remaining
                return

            if pause_flags.get(job_id):
                log("Paused by user. Use Continue to resume.", "warning")
                job["status"] = "paused"
                ctx["remaining_members"] = remaining
                return

            member = remaining[0]
            uid   = str(member.id) if hasattr(member, "id") else str(member)
            uname = member.username if hasattr(member, "username") else ""
            fname = member.first_name if hasattr(member, "first_name") else uid
            display = fname or uname or uid

            if uid in existing_ids:
                job["skipped"] += 1
                job["done"] += 1
                log(f"SKIP (already in group): {display}", "warning")
                remaining.pop(0)
                continue

            sync_connected_accounts()
            await restore_flooded()

            if not active_pool:
                if flooded_pool:
                    nearest = min(flooded_pool.values())
                    wait_sec = max(10, int(nearest - datetime.now().timestamp()) + 5)
                    log(f"All accounts flooded/disconnected. Waiting {wait_sec}s...", "warning")
                    job["status"] = "paused_all_flooded"
                    for _ in range(wait_sec):
                        if stop_flags.get(job_id):
                            ctx["remaining_members"] = remaining
                            job["status"] = "stopped"
                            return
                        if pause_flags.get(job_id):
                            ctx["remaining_members"] = remaining
                            job["status"] = "paused"
                            return
                        await asyncio.sleep(1)
                    sync_connected_accounts()
                    await restore_flooded()
                    job["status"] = "running"

                if not active_pool:
                    log("No active accounts. Pausing — connect more accounts and press Continue.", "error")
                    job["status"] = "paused"
                    ctx["remaining_members"] = remaining
                    return

            added = False
            loops = 0
            while not added and active_pool:
                if stop_flags.get(job_id) or pause_flags.get(job_id):
                    break

                loops += 1
                if loops > len(session_ids) * 2 + 4:
                    break

                sid = active_pool[0]
                client_obj = clients.get(sid, {}).get("client")
                if not client_obj:
                    active_pool.pop(0)
                    update_job_account(job, active_pool, flooded_pool, session_ids)
                    continue

                try:
                    user = None
                    emap = await ensure_source_map(sid)
                    
                    if sid not in active_pool:
                        continue

                    if uid in emap: user = emap[uid]
                    if user is None and uname:
                        try: user = await client_obj.get_entity(f"@{uname}")
                        except: user = None
                    if user is None:
                        try: user = await client_obj.get_entity(int(uid))
                        except: user = None
                    if user is None:
                        for other_sid in active_pool:
                            if other_sid == sid: continue
                            omap = source_entities.get(other_sid) or {}
                            if uid in omap:
                                user = omap[uid]
                                break

                    if user is None:
                        raise ValueError("Could not find the input entity")

                    tgt_ent = await client_obj.get_entity(target_link)
                    await client_obj(InviteToChannelRequest(tgt_ent, [user]))

                    job["success"] += 1
                    job["done"] += 1
                    acc_success[sid] += 1
                    existing_ids.add(uid)
                    log(f"Added: {display} [{acc_success[sid]}/{limit_per_account}] via {get_phone(sid)}")
                    added = True

                    if acc_success[sid] >= limit_per_account:
                        active_pool.pop(0)
                        active_pool.append(sid)
                        acc_success[sid] = 0
                        nxt = get_phone(active_pool[0]) if active_pool else "none"
                        log(f"LIMIT HIT {get_phone(sid)} -> rotate. Next: {nxt}", "warning")
                        update_job_account(job, active_pool, flooded_pool, session_ids)

                except UserAlreadyParticipantError:
                    existing_ids.add(uid)
                    job["skipped"] += 1
                    job["done"] += 1
                    log(f"SKIP (already): {display}", "warning")
                    added = True

                except FloodWaitError as e:
                    wait_sec = e.seconds + 15
                    flooded_pool[sid] = datetime.now().timestamp() + wait_sec
                    active_pool.pop(0)
                    log(f"FLOODWAIT {wait_sec}s -> {get_phone(sid)} to flood pool. Switch!", "error")
                    update_job_account(job, active_pool, flooded_pool, session_ids)
                    await restore_flooded()

                except PeerFloodError:
                    flooded_pool[sid] = datetime.now().timestamp() + 600
                    active_pool.pop(0)
                    log(f"PEERFLOOD -> {get_phone(sid)} to flood pool 10min. Switch!", "error")
                    update_job_account(job, active_pool, flooded_pool, session_ids)
                    await restore_flooded()

                except UserBannedInChannelError:
                    if sid in active_pool: active_pool.pop(0)
                    # ដាក់ចូល frozen_pool ដើម្បីប្រាប់ UI ថាវាត្រូវផ្អាកសម្រាប់ Job នេះ
                    frozen_pool[sid] = "banned_from_channel"
                    job["frozen_accounts"] = list(frozen_pool.keys())
                    
                    #ប្ដូរទៅជា Auto-Switch ធម្មតា ដោយមិនហៅ _auto_delete_account(sid)
                    log(f"⛔ BANNED ពី Channel នេះ: {get_phone(sid)} ត្រូវដកចេញ (Auto-Switch) តែមិនលុបលេខទេ!", "warning")
                    update_job_account(job, active_pool, flooded_pool, session_ids)

                except (UserPrivacyRestrictedError, UserNotMutualContactError):
                    job["failed"] += 1
                    job["done"] += 1
                    log(f"PRIVACY: {display}", "warning")
                    added = True

                except Exception as e:
                    err = str(e)
                    el = err.lower()
                    if "frozen" in el or "FROZEN_METHOD_INVALID" in err or "FROZEN_PARTICIPANT" in err:
                        frozen_pool[sid] = "frozen"
                        if sid in active_pool: active_pool.pop(0)
                        job["frozen_accounts"] = list(frozen_pool.keys())
                        log(f"❄️ FROZEN: {get_phone(sid)} removed! Auto-Delete!", "error")
                        update_job_account(job, active_pool, flooded_pool, session_ids)
                        _auto_delete_account(sid)
                    elif ("key is not registered" in el or "authkeyunregistered" in el
                          or "auth_key" in el or "unauthorized" in el or "not authorized" in el):
                        frozen_pool[sid] = "dead_session"
                        if sid in active_pool: active_pool.pop(0)
                        job["frozen_accounts"] = list(frozen_pool.keys())
                        log(f"💀 SESSION ខូច: {get_phone(sid)} removed! Auto-Delete!", "error")
                        update_job_account(job, active_pool, flooded_pool, session_ids)
                        _auto_delete_account(sid)
                    elif "Could not find" in err or "PeerUser" in err or "input entity" in el:
                        job["failed"] += 1
                        job["done"] += 1
                        log(f"NOT FOUND: {display} (username unreachable)", "warning")
                        added = True
                    elif "disconnect" in el or "not connected" in el:
                        if sid in active_pool: active_pool.pop(0)
                        log(f"CONNECTION LOST: {get_phone(sid)} removed!", "error")
                        update_job_account(job, active_pool, flooded_pool, session_ids)
                        _auto_delete_account(sid)
                    elif "banned" in el or "deactivated" in el or "user_deactivated" in el:
                        if sid in active_pool: active_pool.pop(0)
                        frozen_pool[sid] = "banned"
                        job["frozen_accounts"] = list(frozen_pool.keys())
                        log(f"BANNED/DEACTIVATED: {get_phone(sid)} removed! Auto-Delete!", "error")
                        update_job_account(job, active_pool, flooded_pool, session_ids)
                        _auto_delete_account(sid)
                    elif ("can't write" in el or "cant write" in el or "write_forbidden" in el
                          or "chatwriteforbidden" in el or "chat_write_forbidden" in el
                          or ("admin" in el and "required" in el) or "chat_admin_required" in el):
                        if sid in active_pool: active_pool.pop(0)
                        frozen_pool[sid] = "no_permission"
                        job["frozen_accounts"] = list(frozen_pool.keys())
                        log(f"⛔ គ្មានសិទ្ធិក្នុង TARGET: {get_phone(sid)} -> ដកចេញ (Auto-Delete)!", "error")
                        update_job_account(job, active_pool, flooded_pool, session_ids)
                        _auto_delete_account(sid)
                    else:
                        job["failed"] += 1
                        job["done"] += 1
                        log(f"FAIL {display}: {err[:60]}", "error")
                        added = True

            if not added:
                if stop_flags.get(job_id):
                    job["status"] = "stopped"
                    return
                if pause_flags.get(job_id):
                    job["status"] = "paused"
                    return
                job["status"] = "paused"
                log("No accounts available. Pausing.", "error")
                return

            remaining.pop(0)
            ctx["remaining_members"] = remaining
            await asyncio.sleep(1.5)

            if job["done"] % batch_size == 0 and job["done"] > 0 and remaining:
                log(f"Batch delay {delay}s...")
                job["status"] = "paused_batch"
                for _ in range(delay):
                    if stop_flags.get(job_id):
                        job["status"] = "stopped"
                        return
                    if pause_flags.get(job_id):
                        job["status"] = "paused"
                        return
                    await asyncio.sleep(1)
                job["status"] = "running"

        job["status"] = "completed"
        job_contexts.pop(job_id, None)
        log(f"Done! Added:{job['success']} Failed:{job['failed']} Skipped:{job['skipped']}")

    except Exception as e:
        job["status"] = "error"
        log(f"Fatal: {str(e)}", "error")
        job_contexts.pop(job_id, None)