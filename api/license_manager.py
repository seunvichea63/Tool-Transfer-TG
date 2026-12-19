#!/usr/bin/env python3
"""
License Manager — Local machine-locked licensing.

How it works
------------
- Each buyer's machine has a unique HWID (hardware id).
- The seller (you) holds a SECRET_KEY and uses generate_license.py to issue a
  signed key bound to a buyer's HWID + expiry date.
- The Tool verifies the key locally: it recomputes the signature from
  (hwid + expiry + SECRET_KEY) and checks it matches, and that it's not expired.
- A key issued for one machine won't validate on another (HWID won't match).

NOTE: This protects against casual sharing/resale. A determined reverse-engineer
can still patch a local check (no server). For stronger protection use an online
license server.
"""
import hashlib
import hmac
import json
import os
import platform
import subprocess
import uuid
from datetime import datetime, date

# ── CHANGE THIS SECRET! ─────────────────────────────────────────
# This is YOUR private signing secret. Keep it private. Anyone who has it can
# generate valid licenses. Change it to a long random string before selling.
SECRET_KEY = "PTtool_Pro_9xK2mQ7vL4nR8wZ_secret_2026"
# ────────────────────────────────────────────────────────────────

LICENSE_FILE = os.path.join(os.path.dirname(__file__), "license.key")


def get_hwid() -> str:
    """Return a stable hardware id for this machine (Windows-friendly)."""
    parts = []
    # MAC address (stable per network card)
    try:
        parts.append(str(uuid.getnode()))
    except Exception:
        pass
    # Machine name
    try:
        parts.append(platform.node())
    except Exception:
        pass
    # Windows machine GUID (very stable)
    try:
        if platform.system() == "Windows":
            out = subprocess.check_output(
                'reg query "HKLM\\SOFTWARE\\Microsoft\\Cryptography" /v MachineGuid',
                shell=True, stderr=subprocess.DEVNULL,
            ).decode(errors="ignore")
            for line in out.splitlines():
                if "MachineGuid" in line:
                    parts.append(line.split()[-1])
                    break
    except Exception:
        pass
    raw = "|".join(parts) or "unknown-machine"
    return hashlib.sha256(raw.encode()).hexdigest()[:16].upper()


def _sign(hwid: str, expiry: str) -> str:
    """Create a signature for hwid+expiry using the secret."""
    msg = f"{hwid}:{expiry}".encode()
    return hmac.new(SECRET_KEY.encode(), msg, hashlib.sha256).hexdigest()[:24].upper()


def make_license(hwid: str, expiry: str) -> str:
    """Build a license key string: HWID-EXPIRY-SIGNATURE (used by generator)."""
    sig = _sign(hwid, expiry)
    return f"{hwid}-{expiry}-{sig}"


def verify_key(key: str) -> dict:
    """Verify a license key against THIS machine. Returns a dict with details."""
    try:
        key = (key or "").strip().upper().replace(" ", "")
        parts = key.split("-")
        if len(parts) != 3:
            return {"valid": False, "reason": "format ខុស"}
        hwid, expiry, sig = parts

        # Must match this machine
        if hwid != get_hwid():
            return {"valid": False, "reason": "License នេះសម្រាប់ម៉ាស៊ីនផ្សេង (HWID មិនត្រូវ)"}

        # Signature must be valid
        if not hmac.compare_digest(sig, _sign(hwid, expiry)):
            return {"valid": False, "reason": "License key មិនត្រឹមត្រូវ (signature ខុស)"}

        # Expiry check (expiry format: YYYYMMDD; 'LIFETIME' = no expiry)
        if expiry != "LIFETIME":
            try:
                exp = datetime.strptime(expiry, "%Y%m%d").date()
            except ValueError:
                return {"valid": False, "reason": "ថ្ងៃផុតកំណត់ខុស format"}
            if date.today() > exp:
                return {"valid": False, "reason": f"License ផុតកំណត់ហើយ ({exp.isoformat()})", "expired": True}
            days_left = (exp - date.today()).days
            return {"valid": True, "expiry": exp.isoformat(), "days_left": days_left}

        return {"valid": True, "expiry": "LIFETIME", "days_left": None}
    except Exception as e:
        return {"valid": False, "reason": f"error: {str(e)[:50]}"}


def save_license(key: str):
    with open(LICENSE_FILE, "w") as f:
        f.write(key.strip())


def load_license() -> str:
    if os.path.exists(LICENSE_FILE):
        try:
            with open(LICENSE_FILE) as f:
                return f.read().strip()
        except Exception:
            return ""
    return ""


def check_current() -> dict:
    """Verify the saved license file (if any)."""
    key = load_license()
    if not key:
        return {"valid": False, "reason": "គ្មាន License", "hwid": get_hwid()}
    res = verify_key(key)
    res["hwid"] = get_hwid()
    return res
