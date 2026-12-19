═══════════════════════════════════════════
  FOLDER នេះសម្រាប់អ្នកលក់ Tool ប៉ុណ្ណោះ!
  កុំ ship folder នេះ ឱ្យអ្នកទិញ។
═══════════════════════════════════════════

generate_license.py = ប្រើ generate License key ឱ្យអ្នកទិញ

របៀបប្រើ:
1. ដំបូង បើក api/license_manager.py → ប្ដូរ SECRET_KEY ជា string ផ្ទាល់ខ្លួន
   (ត្រូវដូចគ្នាទាំង api/license_manager.py និងពេល build .exe)
2. Copy generate_license.py ទៅដាក់ក្នុង folder api/ (ក្បែរ license_manager.py)
3. Run: cd api && python generate_license.py
4. បញ្ចូល HWID អ្នកទិញ + រយៈពេល → បាន key → ផ្ញើឱ្យអ្នកទិញ
