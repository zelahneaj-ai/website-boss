# 🚀 Secure Free Hosting Deployment Guide - Website Boss

Guide para sa pag-deploy sa imong **Website Boss** portfolio ngadto sa libre ug secure hosting (Vercel o GitHub Pages) nga naay libreng HTTPS (SSL) aron dili ma-hack.

---

## 🛡️ Option 1: Vercel (Pinakapaspas & Pinakasecure - Recommended)

Ang Vercel naghatag og **100% free hosting**, automatic **HTTPS/SSL encryption** (protektado batok sa sniffing/hacking), ug global CDN protection.

### Steps:
1. Paghimo og account sa [Vercel](https://vercel.com) (Libre ra gamit ang GitHub o Email).
2. I-upload ang imong project folder (`index.html`, `admin.html`, ug `vercel.json`) sa usa ka **GitHub Repository**.
3. Sa Vercel Dashboard, i-click ang **"Add New..."** ➔ **"Project"**.
4. I-connect ang imong GitHub repository ug i-click ang **Deploy**.
5. Human sa 30 seconds, mahatagan ka na og secure live URL (e.g., `https://your-portfolio.vercel.app`) nga naay aktibong SSL certificate!

---

## 🌐 Option 2: GitHub Pages (100% Libre & Permanent)

### Steps:
1. I-upload ang imong project files ngadto sa usa ka GitHub Repository.
2. Adto sa **Settings** sa imong GitHub Repository.
3. I-click ang **Pages** sa wala nga menu.
4. Ubos sa **Build and deployment**, pilia ang branch (`main` o `master`) ug i-click ang **Save**.
5. I-check ang **"Enforce HTTPS"** box aron masiguro nga encrypted ang tanang bisita sa imong site.
6. Naa na kay live public link!

---

## 🔒 Security Features Included:
- **HTTPS Enforcement**: Encrypted traffic (walay makabasa sa data sa tunga).
- **X-Frame-Options: DENY**: Protektado batok sa clickjacking.
- **X-Content-Type-Options: nosniff**: Gihunong ang MIME-type sniffing attacks.
- **Strict-Transport-Security (HSTS)**: Pagsiguro nga secure connections lang ang i-accept sa browser.
