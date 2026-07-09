# حقيبتي الالكترونية — rebuild of almalahiaa2010.freehostia.com

Faithful replica of the 2012 Microsoft FrontPage e-portfolio of teacher
عبد الرحيم بشتاوي, rebuilt on PHP 8 + SQLite with the original look preserved.

## Folders

- `original-site/` — byte-for-byte mirror of the old site (343 files), kept as
  the archival reference. The old FrontPage discussion posts live in `_disc1/`.
- `site/` — the rebuilt site. Serve this folder.

## Running locally

```
php -S localhost:8123 -t site
```

or drop `site/` into XAMPP's `htdocs`. Requires PHP 8 with `pdo_sqlite`
(bundled by default). The database `site/data/site.db` is created on first hit.

## What changed vs. the original

| Original (2004-era) | Rebuild |
|---|---|
| FrontPage Server Extensions guestbook (`_vti_bin/shtml.exe`) | PHP + SQLite (`disc1_post.php`, `disc1_toc.php`) with honeypot + math captcha and a no-links rule (the old board had ~198 spam posts) |
| `fpcount.exe` hit counter | SQLite counter on the home page |
| Adobe Flash banners (`wellcome.swf`, `name.swf`) | Played by the bundled [Ruffle](https://ruffle.rs) emulator (`site/ruffle/`) |
| `windows-1256` encoding | UTF-8 |
| Broken guestbook listing | Working listing; 11 genuine posts imported from the old board (`site/scripts/import_legacy.php`) |

Everything else — the five FrontPage themes, the ice nav buttons, the marquee,
the clock, the flowers, the welcome popup — is kept as it was.

## Known losses (unrecoverable)

- Three PDFs and one PPT under `lessons/` were already dead on the old host
  and the site was never archived by the Wayback Machine. Pages note this.
- The Arabic text of `aamaltolabe.htm` (أعمال طلابي) was corrupted in the
  original source file; the wording in `site/aamaltolabe.php` is reconstructed.

## Deploying

Any PHP host works. Make sure `site/data/` is writable by the web server and
not publicly listable (add `deny` rules or move it outside the web root).
