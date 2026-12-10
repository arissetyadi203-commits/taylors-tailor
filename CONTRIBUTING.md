# Branching Strategy & Collaboration Guide (TTA-11)

## Branch Model
- `main` — Baseline stabil yang siap demo/deploy; hanya menerima merge dari `develop` atau hotfix yang sudah lolos CI.
- `develop` — Branch integrasi utama tim untuk menggabungkan fitur dan perbaikan sebelum masuk ke `main`.
- `feat/<ticket>-<short-desc>` — Branch fitur baru dari `develop` (contoh: `feat/tta-12-docker`, `feat/tta-13-ci`).
- `fix/<ticket>-<short-desc>` — Branch perbaikan bug dari `develop` (atau `main` untuk hotfix mendesak).

## Commit & Pull Request Rules
1. Gunakan pesan commit yang jelas dan menyertakan key Jira bila ada, misalnya:
   - `chore(repo): initialize git repository and branching guide (TTA-11)`
   - `feat(docker): add Dockerfile and compose stack (TTA-12)`
   - `ci: add syntax, config toggle, and docker build checks (TTA-13)`
2. Jangan pernah commit file rahasia atau hasil runtime lokal (`.env`, `includes/config.local.php`, `assets/uploads/products/*`). Gunakan `.env.example` dan `includes/config.local.php.example`.
3. Sebelum merge ke `develop` atau `main`, pastikan workflow CI (`.github/workflows/ci.yml`) berstatus hijau:
   - `php -l` seluruh file PHP
   - `node --check` seluruh JS & inline `<script>` HTML
   - Uji `includes/config.php` (`development` vs `production`)
   - Docker image build check

## Alur Kerja Cepat
```bash
git checkout develop
git pull origin develop
git checkout -b feat/tta-xx-nama-fitur
# kerjakan perubahan + jalankan verifikasi
git add .
git commit -m "feat: deskripsi singkat (TTA-XX)"
git push -u origin feat/tta-xx-nama-fitur
```
