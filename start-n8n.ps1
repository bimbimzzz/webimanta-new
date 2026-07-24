$env:WEBHOOK_URL = "https://board-newsletters-executives-reload.trycloudflare.com"
$env:N8N_EDITOR_BASE_URL = "http://localhost:5678"
$env:N8N_PROTOCOL = "https"
$env:N8N_HOST = "board-newsletters-executives-reload.trycloudflare.com"
Write-Host "Starting N8N with WEBHOOK_URL: $env:WEBHOOK_URL"
npx n8n start
