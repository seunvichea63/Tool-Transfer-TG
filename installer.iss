; ===== PT-Transfer-TOOL Installer (Inno Setup) =====
; ត្រូវដំឡើង Inno Setup ជាមុន: https://jrsoftware.org/isdl.php
; បន្ទាប់មក open file នេះក្នុង Inno Setup → Build → បាន Setup.exe

#define MyAppName "Tool Transfer Member"
#define MyAppVersion "3.0"
#define MyAppPublisher "Tool Transfer Member"
#define MyAppExeName "TG-Tool.exe"

[Setup]
AppId={{8F3A1C20-PT00-4B11-9A22-TGTOOLPRO001}}
AppName={#MyAppName}
AppVersion={#MyAppVersion}
AppPublisher={#MyAppPublisher}
DefaultDirName={autopf}\{#MyAppName}
DefaultGroupName={#MyAppName}
DisableProgramGroupPage=yes
OutputBaseFilename=PT-Transfer-TOOL-Setup
Compression=lzma2
SolidCompression=yes
WizardStyle=modern
SetupIconFile=assets\app.ico
PrivilegesRequired=lowest

[Languages]
Name: "english"; MessagesFile: "compiler:Default.isl"

[Tasks]
Name: "desktopicon"; Description: "បង្កើត icon លើ Desktop"; GroupDescription: "Shortcuts:"

[Files]
; យកអ្វីៗទាំងអស់នៅក្នុង Folder dist\TG-Tool ទៅដាក់ក្នុង Folder គោលដៅ (កម្មវិធី + Library ផ្សេងៗ)
Source: "dist\TG-Tool\*"; DestDir: "{app}"; Flags: ignoreversion recursesubdirs

; នេះគឺជាចំណុចសំខាន់៖ បញ្ជាឱ្យ Inno Setup ចម្លង Folder api ពី Project របស់អ្នក ទៅដាក់ក្នុង Folder គោលដៅ
Source: "api\*"; DestDir: "{app}\api"; Flags: ignoreversion recursesubdirs

; ចម្លងឯកសារផ្សេងៗទៀតដែលត្រូវការ
Source: "assets\*"; DestDir: "{app}\assets"; Flags: ignoreversion recursesubdirs
Source: "index.php"; DestDir: "{app}"; Flags: ignoreversion

[Icons]
Name: "{autodesktop}\{#MyAppName}"; Filename: "{app}\{#MyAppExeName}"; WorkingDir: "{app}"; Tasks: desktopicon

[Run]
Filename: "{app}\{#MyAppExeName}"; Description: "បើក {#MyAppName}"; Flags: nowait postinstall skipifsilent