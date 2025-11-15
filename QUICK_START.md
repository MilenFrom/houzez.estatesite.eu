# Houzez Data Manager - Quick Start Guide

Get up and running with the Houzez Data Manager in 5 minutes!

---

## What You'll Need

- ✅ WordPress website (installed and running)
- ✅ Houzez theme (installed and activated)
- ✅ File access to your WordPress root directory
- ✅ Web browser (Chrome, Firefox, Safari, or Edge)

---

## Installation (2 minutes)

### Step 1: Download Files

You should have these files:
- `dashboard.html`
- `hzd-api.php`
- `hzd.php`

### Step 2: Upload to WordPress Root

Upload all files to your WordPress root directory (same folder as `wp-config.php` and `wp-load.php`).

**Via FTP:**
```
/public_html/
├── wp-config.php
├── wp-load.php
├── dashboard.html    ← Upload here
├── hzd-api.php       ← Upload here
└── hzd.php          ← Upload here
```

**Via File Manager:**
1. Log into cPanel
2. Navigate to File Manager
3. Go to public_html (or your WordPress directory)
4. Upload the three files

### Step 3: Set Permissions

Set file permissions to **644**:

**Via FTP Client:**
- Right-click each file → Permissions → 644

**Via SSH:**
```bash
cd /path/to/wordpress
chmod 644 dashboard.html hzd-api.php hzd.php
```

**Via cPanel File Manager:**
- Right-click file → Change Permissions → 644

---

## First Use (3 minutes)

### Step 1: Access the Dashboard

Open your browser and go to:
```
https://your-domain.com/dashboard.html
```

Replace `your-domain.com` with your actual website address.

**Example:**
- `https://estatesite.eu/dashboard.html`
- `https://myrealestate.com/dashboard.html`

### Step 2: You Should See

✅ A purple gradient dashboard with the title "Houzez Data Manager Dashboard"

✅ Three buttons:
- Update Translations (purple)
- Update Custom Fields (pink)
- Run Both Operations (blue)

✅ Status showing "Idle"

✅ Four statistics cards all showing "0"

✅ A dark activity log at the bottom

### Step 3: Run Your First Operation

**For initial setup, click "Run Both Operations"**

Watch the magic happen:
1. Status changes to "Processing" with a spinner
2. Progress bar fills from 0% to 100%
3. Activity log shows detailed steps
4. Statistics update in real-time
5. After 10-15 seconds, status shows "Completed Successfully"

### Step 4: Verify Results

1. **Check Statistics:**
   - Translations Processed: Should show ~416
   - Custom Fields Updated: Should show 9
   - Total Operations: 1
   - Success Rate: 100%

2. **Check Activity Log:**
   - Should show green success messages
   - Look for "✓ Database updated successfully"

3. **Check Your Website:**
   - Visit your property listings
   - Forms should now be in Bulgarian
   - Custom fields should be available when adding properties

---

## What Each Button Does

### 🟣 Update Translations
**What it does:** Updates 416 Bulgarian language strings

**When to use:**
- After installing Houzez
- After Houzez updates
- When translation files change

**Time:** ~5-10 seconds

**You'll see changes in:**
- Search forms
- Property pages
- Contact forms
- User dashboard

### 🟢 Update Custom Fields
**What it does:** Creates 9 Bulgarian real estate fields

**When to use:**
- After installing Houzez
- When adding new property types
- When field definitions change

**Time:** ~3-5 seconds

**New fields:**
- Етаж (Floor)
- Етажи (Total Floors)
- Обзавеждане (Furnishing)
- Вид строителство (Construction Type)
- Цена кв.м. (Price per m²)
- Отопление (Heating Type)
- Ново строителство (New Construction)
- Балкони (Balcony Count)
- Тоалетни/Бани (Toilet/Bathroom Count)

### 🔵 Run Both Operations
**What it does:** Runs both translations AND custom fields

**When to use:**
- First time setup
- Complete system updates
- After moving to new server

**Time:** ~10-15 seconds

---

## Common Scenarios

### Scenario 1: Fresh Houzez Installation

**What to do:**
1. Install WordPress
2. Install and activate Houzez theme
3. Upload dashboard files
4. Access dashboard
5. Click **"Run Both Operations"**
6. Wait for completion
7. Your site is now fully Bulgarian!

### Scenario 2: Houzez Theme Update

**What to do:**
1. Update Houzez theme via WordPress
2. Access dashboard
3. Click **"Update Translations"**
4. Verify translations still work

### Scenario 3: Adding New Translation

**What to do:**
1. Update `translations.json` file on server
2. Access dashboard
3. Click **"Update Translations"**
4. New translations applied!

### Scenario 4: Adding New Custom Field

**What to do:**
1. Update `custom_fields.json` file on server
2. Access dashboard
3. Click **"Update Custom Fields"**
4. New field available!

---

## Reading the Dashboard

### Status Badge (Top Section)

- **Gray "Idle"** → Ready to work
- **Blue "Processing"** → Working now
- **Green "Completed Successfully"** → Just finished, all good!
- **Red "Operation Failed"** → Something went wrong, check log

### Progress Bar

- **0%** → Not started
- **25%** → Fetching data from server
- **50%** → Processing data
- **75%** → Updating database
- **100%** → Done!

### Activity Log (Bottom Section)

**Colors mean:**
- **Blue text** → Information
- **Green background** → Success
- **Orange background** → Warning
- **Red background** → Error

**Look for:**
- ✓ (checkmark) = Success
- ✗ (X mark) = Error
- [Time] = When it happened

---

## Troubleshooting

### Dashboard Won't Load

**Check:**
1. Is `dashboard.html` in the correct directory?
2. Did you type the URL correctly?
3. Try clearing browser cache (Ctrl+F5)

**Fix:**
- Verify file location
- Check file permissions (should be 644)
- Try different browser

### "Connection Error" Message

**Check:**
1. Is `hzd-api.php` in the same directory?
2. Is WordPress working properly?
3. Are file permissions correct?

**Fix:**
```bash
# Set correct permissions
chmod 644 hzd-api.php

# Verify WordPress loads
php -r "require 'wp-load.php'; echo 'OK';"
```

### Operation Fails

**Check activity log for:**
- "Unable to fetch data" → Internet/URL issue
- "Invalid JSON format" → JSON file corrupted
- "Failed to update database" → Database permissions

**Quick fixes:**
1. Try operation again
2. Check internet connection
3. Verify JSON URLs work in browser:
   - https://houzez.estatesite.eu/translations.json
   - https://houzez.estatesite.eu/custom_fields.json

### Changes Don't Appear on Website

**Try:**
1. Clear WordPress cache
2. Clear browser cache (Ctrl+Shift+Del)
3. Hard refresh page (Ctrl+F5)
4. Check correct site (not staging/dev)

---

## Security (Important!)

### ⚠️ Security Warning

**The dashboard has NO password protection by default!**

Anyone who knows the URL can run operations.

### Quick Security Fix

#### Option 1: Password Protect with .htaccess

Create `.htaccess` file in same directory:

```apache
<Files "dashboard.html">
    AuthType Basic
    AuthName "Restricted"
    AuthUserFile /full/path/to/.htpasswd
    Require valid-user
</Files>

<Files "hzd-api.php">
    AuthType Basic
    AuthName "Restricted"
    AuthUserFile /full/path/to/.htpasswd
    Require valid-user
</Files>
```

Create password file:
```bash
htpasswd -c .htpasswd admin
```

#### Option 2: Rename Files

Rename to something unique:
```
dashboard.html → dashboard-secret-abc123.html
hzd-api.php → hzd-api-secret-abc123.php
```

Update dashboard.html to reference new API file.

#### Option 3: Delete When Not Needed

If you only need it once:
1. Use the dashboard
2. Delete `dashboard.html` and `hzd-api.php`
3. Keep `hzd.php` for command-line use

---

## Next Steps

Now that you're up and running:

1. **Bookmark the dashboard** for easy access
2. **Test on your website** - create a property and see new fields
3. **Read the full guide** - `USER_GUIDE.md` for all features
4. **Secure the dashboard** - Add password protection
5. **Schedule regular checks** - Run after theme updates

---

## Need More Help?

**For detailed information:**
- 📖 `USER_GUIDE.md` - Complete user documentation
- 🔧 `TECHNICAL_DOCS.md` - Developer documentation
- 📋 `DASHBOARD_README.md` - Installation details

**For developers:**
- View `TECHNICAL_DOCS.md` for API reference
- Check `hzd-api.php` code comments
- Review browser console for errors (F12)

---

## Cheat Sheet

### Quick Commands

```bash
# CLI usage (if dashboard unavailable)
php hzd.php -translate
php hzd.php -custom-fields

# Check files exist
ls -la dashboard.html hzd-api.php hzd.php

# Set permissions
chmod 644 *.html *.php

# Test API
curl -X POST https://your-site.com/hzd-api.php -d "operation=translate"
```

### Quick Checklist

Before running operations:
- [ ] Backup database
- [ ] Verify Houzez theme active
- [ ] Check internet connection
- [ ] Close other operations

After running operations:
- [ ] Check activity log for errors
- [ ] Verify statistics updated
- [ ] Test website functionality
- [ ] Clear cache if needed

---

## Summary

✅ **Upload 3 files** to WordPress root

✅ **Visit** `your-domain.com/dashboard.html`

✅ **Click** "Run Both Operations"

✅ **Wait** 10-15 seconds

✅ **Done!** Your site is now Bulgarian-ready

---

**Questions?** Check `USER_GUIDE.md` for detailed explanations!

**Problems?** See troubleshooting section above or `TECHNICAL_DOCS.md`

**Ready to advanced usage?** Read `TECHNICAL_DOCS.md` for customization options

---

*Last updated: 2025-11-15 | Version 1.0*
