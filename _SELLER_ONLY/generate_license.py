#!/usr/bin/env python3
"""
License Generator — FOR THE SELLER ONLY. Keep this file private; do NOT ship it
to buyers.

Usage:
  python generate_license.py

Then enter the buyer's HWID (they get it from the Tool's License screen) and how
long the license should last. It prints a license key to give to the buyer.
"""
import sys
from datetime import date, timedelta

# Import the same signing logic / SECRET used by the Tool
import license_manager as lm # type: ignore


def main():
    print("=" * 50)
    print("  LICENSE GENERATOR ")
    print("=" * 50)

    if lm.SECRET_KEY.startswith("CHANGE_ME"):
        print("\n⚠️  ការព្រមាន: អ្នកមិនទាន់ប្ដូរ SECRET_KEY ទេ!")
        print("   បើក api/license_manager.py → ប្ដូរ SECRET_KEY ជា string ផ្ទាល់ខ្លួន")
        print("   (បើមិនប្ដូរ អ្នកផ្សេងអាច generate license បាន)\n")

    hwid = input("Please enter HWID client: ").strip().upper()
    if not hwid:
        print("HWID ទទេ — បោះបង់")
        return

    print("\n Select License:")
    print("  1) 30 days (1 month)")
    print("  2) 90 days (3 months)")
    print("  3) 365 days (1 year)")
    print("  4) LIFETIME (no expiry)")
    print("  5) Custom (enter days)")
    choice = input("Select (1-5): ").strip()

    if choice == "1":
        expiry = (date.today() + timedelta(days=30)).strftime("%Y%m%d")
    elif choice == "2":
        expiry = (date.today() + timedelta(days=90)).strftime("%Y%m%d")
    elif choice == "3":
        expiry = (date.today() + timedelta(days=365)).strftime("%Y%m%d")
    elif choice == "4":
        expiry = "LIFETIME"
    elif choice == "5":
        days = int(input("ចំនួនថ្ងៃ: ").strip())
        expiry = (date.today() + timedelta(days=days)).strftime("%Y%m%d")
    else:
        print("ជម្រើសខុស — បោះបង់")
        return

    key = lm.make_license(hwid, expiry)
    print("\n" + "=" * 50)
    print("  LICENSE KEY (ផ្ញើឱ្យអ្នកទិញ):")
    print("=" * 50)
    print(f"\n  {key}\n")
    print(f"  HWID:   {hwid}")
    print(f"  Expiry: {expiry}")
    print("=" * 50)


if __name__ == "__main__":
    main()
