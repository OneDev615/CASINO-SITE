Set-Location -LiteralPath $PSScriptRoot
Set-Location -LiteralPath ".\server"
& "C:\Program Files\nodejs\node.exe" "server.js" *> "..\logs\node-server-combined.log"
