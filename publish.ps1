# Stage, commit, and push the temple don project to its Cambodia GitHub repository.
$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot

$expectedUrl = 'https://github.com/Butterfly-08/cambodia.git'
$branch = (& git branch --show-current).Trim()
if ($LASTEXITCODE -ne 0 -or $branch -ne 'main') {
    throw "Expected the main branch; current branch is '$branch'."
}

$remoteUrl = & git remote get-url cambodia 2>$null
if ($LASTEXITCODE -ne 0) {
    throw "The 'cambodia' remote is not configured."
}
$remoteUrl = $remoteUrl.Trim().TrimEnd('/')
if (-not ($remoteUrl -eq $expectedUrl -or $remoteUrl -eq $expectedUrl.TrimEnd('.git'))) {
    throw "The 'cambodia' remote does not match the expected GitHub repository."
}

& git ls-files --error-unmatch -- .env *> $null
if ($LASTEXITCODE -eq 0) {
    throw '.env is tracked by Git. Remove it from tracking before publishing.'
}
& git check-ignore --quiet -- .env
if ($LASTEXITCODE -ne 0) {
    throw '.env is not ignored by Git. Review .gitignore before publishing.'
}

$message = Read-Host 'Commit message'
if ([string]::IsNullOrWhiteSpace($message)) {
    throw 'A commit message is required.'
}

& git add --all
if ($LASTEXITCODE -ne 0) { throw 'Git could not stage the project changes.' }

$staged = @(& git diff --cached --name-only)
if ($LASTEXITCODE -ne 0) { throw 'Could not inspect staged changes.' }
if ($staged.Count -eq 0) {
    Write-Host 'No changes to commit.'
    exit 0
}
if ($staged -contains '.env') {
    throw '.env was staged. Nothing was committed or pushed.'
}

$diffLines = @(& git diff --cached --unified=0)
if ($LASTEXITCODE -ne 0) { throw 'Could not review staged changes.' }
$addedLines = $diffLines | Where-Object { $_ -match '^\+(?!\+)' }
$secretPattern = '(?i)(gh[pousr]_[A-Za-z0-9]{20,}|github_pat_[A-Za-z0-9_]{20,}|AKIA[0-9A-Z]{16}|-----BEGIN (RSA |EC |OPENSSH )?PRIVATE KEY-----)'
if ($addedLines -match $secretPattern) {
    throw 'A staged change resembles a credential or private key. Review it before publishing.'
}

Write-Host 'Staged files:'
$staged | ForEach-Object { Write-Host "  $_" }
& git commit -m $message
if ($LASTEXITCODE -ne 0) { throw 'Git could not create the commit.' }
& git push --set-upstream cambodia main
if ($LASTEXITCODE -ne 0) { throw 'The push failed. The local commit is still available.' }

