# CamFetch
Grab cam shots from a target's phone front camera or PC webcam simply by sending a link. Useful for client-side security audits, testing browser policy configurations, and demonstrating user privacy awareness.

# What is CamFetch?
CamFetch is an educational penetration testing utility that hosts client-side templates on an in-built PHP server and exposes them to the internet using secure tunnels (Ngrok & Cloudflare). When a user visits the generated link, the page requests camera and location permissions. If granted, the tool captures webcam photos and GPS telemetry data, saving them locally for analysis.

## Features
- **AAA Meme Vault (Private Cloud Space)**: A light, solid, professional corporate dashboard representing a private Instagram meme page cloud drive. Features simulated media uploads, success screens, and credential logging.
- **AI Face Scanner & Avatar Creator**: Futuristic scanning tool layout.
- **Google Meet (Modern Meeting)**: Zoom/Google Meet layout mimicking real video conferencing invites.
- **Selfie Camera Filter Studio**: Live filters mock camera suite.
- **GPS Location Tracking**: Collects longitude, latitude, and accuracy telemetry with a direct Google Maps link.
- **Secure Tunneling Integration**: Cloudflare and Ngrok integration for local network forwarding.

## Tested On:
- Kali Linux
- Termux
- MacOS
- Ubuntu
- Parrot Security OS
- Windows (WSL / Git Bash)

# Installation & Requirements
The tool requires PHP for hosting local web templates and wget to fetch automated binaries.

To install and run:
```bash
# Clone the repository
git clone https://github.com/BurhanHamidDar/CamFetch.git

# Enter the directory
cd CamFetch

# Launch the tool
bash camfetch.sh
```

## Clean Logs & Cache:
To wipe captured images, location logs, and cache dumps:
```bash
bash cleanup.sh
```

---

## Author & Developer
- **Developer:** Burhan Hamid
- **Website:** [burhanhamid.in](https://burhanhamid.in)
- **Instagram:** [@let_me_code__](https://www.instagram.com/let_me_code__)

## Credits & Inspirations
- Inspired by the original CamPhish project by TechChip.
- Conceptual frameworks inspired by @thelinuxchoice.

---

### Educational Disclaimer
CamFetch is created solely for educational purposes, authorized security awareness training, and penetration testing audits under supervision. The developer is not responsible for any misuse, unauthorized deployments, or illegal activities.
