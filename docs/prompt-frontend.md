# Prompt frontend (OpenCode)

Baca AGENTS.md, docs/PRD.md, dan folder design/.
Buat halaman publik portal LPPM di proyek Laravel ini:
- resources/views/layouts/app.blade.php (memakai @yield("content"), navbar dengan menu hamburger Alpine.js, footer)
- resources/views/home.blade.php (hero, sambutan, berita, pengumuman, visi-misi, program studi, fasilitas, 3 hibah terbaru dari variabel $grants)
Berita, pengumuman, dan konten profil cukup data statis.
Gunakan Tailwind CSS lewat @vite. Setiap hibah punya kolom title, type, funder, amount, deadline, description.
Route yang tersedia: route('home'), route('hibah'), route('login').
Jangan ubah controller, model, migration, routes, dan view di folder admin, auth, serta hibah.blade.php.
