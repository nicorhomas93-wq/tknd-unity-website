# TKND Unity GbR – Website

Öffentliche Website mit Leistungen, Projekten, Kontakt, Anfrageformular, Anmelden und rechtlichen Seiten.

## Technik

- **PHP** (Seiten mit `inc/header.php` / `inc/footer.php`)
- **Auth** über externe API (`api.tknd-unity-gbr.com`), konfigurierbar in `inc/config.php` (`$tknd_api_url`)
- **Kontakt/Anfrage**: PHPMailer + optional CRM-Anbindung

## Konfiguration

- **`inc/config.php`** – Firmenname, Basis-URL, API-URL (wird von allen Seiten genutzt).
- **`config.mail.example.php`** → nach `config.mail.php` kopieren und SMTP-Daten eintragen (für Kontaktformular).
- **`config.crm.example.php`** → nach `config.crm.php` kopieren, wenn Anfragen ins CRM übernommen werden sollen.

Die Dateien `config.mail.php` und `config.crm.php` stehen in `.gitignore` und werden nicht ins Repository übernommen.

## Deployment (z. B. Strato)

- Siehe `deploy/update-website.ps1` (SCP/SSH).
- Nach dem Upload: `config.mail.php` und ggf. `config.crm.php` auf dem Server anlegen (werden vom Skript nicht überschrieben).
- **phpinfo.php** nicht auf Produktion belassen (steht in `.gitignore`).

## Wichtige Dateien

| Datei / Ordner     | Beschreibung                    |
|--------------------|----------------------------------|
| `index.php`        | Startseite                      |
| `leistungen.php`   | Leistungen                      |
| `projekte.php`     | Referenzen                      |
| `ueber-uns.php`    | Über uns                        |
| `kontakt.php`      | Kontaktformular                 |
| `anfrage-stellen.php` | Anfrage mit Anhang          |
| `anmelden.php`     | Login & Registrierung (API)     |
| `impressum.php`    | Impressum                       |
| `datenschutz.php`  | Datenschutzerklärung            |
| `404.php`          | Fehlerseite                     |
| `inc/`             | Header, Footer, Config          |
| `assets/`          | CSS, JS, Bilder                 |

## SEO

- Meta-Beschreibungen, Canonical, Open Graph, Twitter Cards, JSON-LD (Organization).
- `sitemap.xml` und `robots.txt` für die Domain in `inc/config.php` (`$tknd_site_url`).
