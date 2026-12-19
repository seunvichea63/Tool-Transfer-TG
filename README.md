# PT-Transfer-TOOL PRO

Desktop App (Windows) — Telegram member transfer ជាមួយ License system។

═══════════════════════════════════════════════
## 🖥️ ការដំឡើង (Desktop App)
═══════════════════════════════════════════════

### វិធី A — Run ដោយ Python (ងាយសម្រាប់សាក)
1. ដំឡើង Python 3.10+ (https://www.python.org/downloads/ → check "Add to PATH")
2. Double-click **`1-INSTALL.bat`** (ដំឡើង dependencies លើកដំបូងតែម្ដង)
3. Double-click **`START-APP.bat`** → app បើកជា window ✅

### វិធី B — ធ្វើ Installer (.exe Setup ឱ្យអ្នកទិញ)
1. Double-click **`BUILD-EXE.bat`** → build `TG-Tool.exe` (ក្នុង `dist\`)
2. ដំឡើង **Inno Setup** (https://jrsoftware.org/isdl.php)
3. Open **`installer.iss`** ក្នុង Inno Setup → Build
4. បាន **`PT-Transfer-TOOL-Setup.exe`** → ផ្ញើឱ្យអ្នកទិញ install ដូច software ធម្មតា

═══════════════════════════════════════════════
## 🔐 License System (សម្រាប់អ្នកលក់ Tool)
═══════════════════════════════════════════════

License ចងភ្ជាប់នឹង **HWID** (ម៉ាស៊ីនអ្នកទិញ) + **ថ្ងៃផុតកំណត់**។
អ្នកទិញយក key ទៅឱ្យអ្នកផ្សេងប្រើមិនបាន (HWID មិនត្រូវ)។

### ⚙️ Setup លើកដំបូង (សំខាន់!)
បើក **`api/license_manager.py`** → ប្ដូរ `SECRET_KEY` ជា string វែងផ្ទាល់ខ្លួន។
> នេះជា secret របស់អ្នក។ កុំឱ្យអ្នកផ្សេងដឹង — អ្នកដែលមានវាអាច generate license បាន។
> ** កុំ ship file `generate_license.py` ឱ្យអ្នកទិញ ** (រក្សាទុកសម្រាប់អ្នកប៉ុណ្ណោះ)។

### របៀបលក់ License
1. អ្នកទិញបើក Tool → ឃើញ screen License → copy **HWID** ផ្ញើមកអ្នក
2. អ្នក run: `python generate_license.py` → បញ្ចូល HWID + រយៈពេល (30/90/365 ថ្ងៃ / LIFETIME)
3. វា print **License key** → ផ្ញើឱ្យអ្នកទិញ
4. អ្នកទិញបញ្ចូល key → Activate → ប្រើបាន

> ⚠️ Local license ការពារការ share/resale បាន ~95%។ អ្នកចេះ reverse-engineer ខ្ពស់
> អាច crack បាន (ព្រោះគ្មាន server)។ បើចង់ការពារ 100% ត្រូវ Online license (server)។

═══════════════════════════════════════════════
## 🎨 UI Theme
═══════════════════════════════════════════════
- **5 ពណ៌**: Blue · Purple · Emerald · Rose · Orange (ចុច swatch ខាងស្ដាំលើ)
- **Light / Dark mode**: ចុច 🌙/☀️ ខាងស្ដាំលើ
- ការកំណត់ត្រូវ save ស្វ័យប្រវត្តិ

═══════════════════════════════════════════════
## ✨ Features
═══════════════════════════════════════════════
- ⚡ Auto API (ដាក់តែ phone)
- 📡 Transfer member ពី **Group និង Channel** (channel ត្រូវជា admin ដើម្បីទាញ subscribers)
- 🔄 Incremental fetch (member ថ្មីៗ)
- 🏷️ Filter @username only
- 🔗 Auto-Join Source + 🎯 Auto-Join Target
- ⏱️ Join Delay
- ❄️ Freeze auto-switch + 💀 Dead-session auto-remove
- 🔍 Diagnose accounts
- Multi-account, Stop/Pause/Continue, Export CSV
- 🔤 Font ខ្មែរស្អាត (Kantumruy Pro)

═══════════════════════════════════════════════
## 🔑 Account
═══════════════════════════════════════════════
- Account នៅក្នុង `api\sessions\` (session + _meta.json គូគ្នា)
- ⚡ Connect All → 🔍 Diagnose

## ⚠️ ចំណាំ
- កុំ add លឿន/ច្រើនពេក → ការពារ freeze (Limit/Account ទាប + Delay ខ្ពស់)
- App ត្រូវការ internet (font + Telegram)
