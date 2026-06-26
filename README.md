# Multilingual Personal Portfolio (Laravel CMS)

A fully self-manageable, multilingual portfolio website built with **Laravel**. Every piece of content is editable from a custom admin panel — **no code editing required**.

🌍 **5 languages**: English, Arabic, German, Sorani Kurdish, Badini Kurdish (with full RTL support)

![Portfolio preview](screenshots/preview.png)

> 🔗 **Live demo**: [hasanmohammed.com](https://hasanmohammed.com) — built with this template.

## ✨ Features

- **Everything editable from the admin panel** — sections, projects, skills, education, certifications, achievements, languages, and even UI labels
- **5 languages** with full right-to-left (RTL) support
- **Show / hide / reorder** any section from the dashboard
- **Editable animated terminal** with automatic syntax highlighting
- **Upload** profile image, CV, logo, and project images
- **Manage your own admin account** (email & password) from the panel
- Dark mode, responsive design, SEO-friendly

## 🛠️ Tech Stack

Laravel · PHP · MySQL · Blade · Tailwind CSS · Alpine.js

## 🚀 Installation

```bash
git clone https://github.com/yourusername/portfolio-template.git
cd portfolio-template
composer install
cp .env.example .env
php artisan key:generate
# configure your database in .env, then:
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Default admin login (change immediately after first login):
- Email: `you@example.com`
- Password: `ChangeMe123!`

You can set your own admin credentials via `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before seeding.

## 📝 Usage

After installation, log in to `/admin` and edit everything from there — no need to touch the code. Add your content in any of the 5 supported languages.

## 📄 License

Open source — free to use and adapt.
