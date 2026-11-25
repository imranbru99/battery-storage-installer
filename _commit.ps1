$ErrorActionPreference = "Continue"
Set-Location "C:\Users\USER\Documents\25\battery-storage-installer"

$env:GIT_AUTHOR_NAME = "Imran Ahmed"
$env:GIT_AUTHOR_EMAIL = "me@imrandev.bd"
$env:GIT_COMMITTER_NAME = "Imran Ahmed"
$env:GIT_COMMITTER_EMAIL = "me@imrandev.bd"

git add -A
cmd /c "git rm --cached .env 2>nul"
cmd /c "git rm --cached database/database.sqlite 2>nul"

$tree = git write-tree
Write-Host "Tree=$tree"

$msgFile = Join-Path $env:TEMP "stormvault-commit.txt"
[System.IO.File]::WriteAllText($msgFile, "Launch Stormvault Energy Co. Laravel 13 + Filament 3 battery storage site, ERP, and AI.`n")

$psi = New-Object System.Diagnostics.ProcessStartInfo
$psi.FileName = "git"
$psi.Arguments = "commit-tree $tree -F `"$msgFile`""
$psi.RedirectStandardOutput = $true
$psi.RedirectStandardError = $true
$psi.UseShellExecute = $false
$psi.CreateNoWindow = $true
$psi.Environment["GIT_AUTHOR_NAME"] = "Imran Ahmed"
$psi.Environment["GIT_AUTHOR_EMAIL"] = "me@imrandev.bd"
$psi.Environment["GIT_COMMITTER_NAME"] = "Imran Ahmed"
$psi.Environment["GIT_COMMITTER_EMAIL"] = "me@imrandev.bd"
$p = [System.Diagnostics.Process]::Start($psi)
$stdout = $p.StandardOutput.ReadToEnd()
$stderr = $p.StandardError.ReadToEnd()
$p.WaitForExit()
Write-Host "stdout=$stdout"
Write-Host "stderr=$stderr"
$commit = $stdout.Trim()
if ($commit -notmatch '^[0-9a-f]{40}$') { throw "commit-tree failed: $stdout $stderr" }

git update-ref refs/heads/main $commit
git symbolic-ref HEAD refs/heads/main
git log -1 --format="AUTHOR: %an <%ae>`nCOMMITTER: %cn <%ce>`nSUBJECT: %s"
git log -1 --format="%B" | Out-Host
Write-Host "DONE $commit"
