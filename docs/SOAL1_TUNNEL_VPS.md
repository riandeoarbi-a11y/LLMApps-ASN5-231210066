# Soal 1 — Tunnel VPS & Konfigurasi Service Ollama

## A. Instalasi Ollama & pull model di VPS (Ubuntu)
Login ke VPS lalu jalankan:

```bash
curl -fsSL https://ollama.com/install.sh | sh
ollama pull qwen2.5-coder:7b
ollama pull llama3.2:3b
systemctl status ollama        # pastikan "active (running)"
curl http://127.0.0.1:11434/api/tags
```

Ollama di VPS cukup mendengarkan di 127.0.0.1:11434 (tidak dibuka ke publik);
akses dari laptop dilakukan lewat SSH tunnel sehingga port 11434 tidak perlu dibuka di firewall.

## B. SSH tunnel dari laptop staf (port lokal 11435 -> remote 11434)
Jalankan di laptop (Git Bash / PowerShell / CMD) dan biarkan jendelanya terbuka:

```bash
ssh -N -L 11435:127.0.0.1:11434 -o ServerAliveInterval=60 USER@IP_VPS
```

- `-N` : hanya membuat tunnel, tanpa membuka shell
- `-L 11435:127.0.0.1:11434` : port 11435 di laptop diteruskan ke 127.0.0.1:11434 di VPS
- `-o ServerAliveInterval=60` : kirim keep-alive tiap 60 detik agar tunnel tidak terputus

## C. Konfigurasi Laravel (.env)
```dotenv
OLLAMA_BASE_URL=http://127.0.0.1:11435
OLLAMA_DEFAULT_MODEL=llama3.2:3b
OLLAMA_TIMEOUT=120
```
Lalu: `php artisan config:clear`

## D. Bukti (output wajib)
Di terminal lain (tunnel tetap aktif):
```bash
curl http://127.0.0.1:11435/api/tags
```
Output berisi daftar model di VPS (`qwen2.5-coder:7b`, `llama3.2:3b`) -> screenshot.
