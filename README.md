# BrutalBomber - Ultimate SMS Bomber

![BrutalBomber](https://img.shields.io/badge/Version-v2.0.0-red)
![License](https://img.shields.io/badge/License-Educational-red)

BrutalBomber is a powerful PHP-based SMS bombing tool with a modern dark UI featuring red accents and glassmorphism effects. It provides real-time tracking of message delivery status, proxy support for enhanced anonymity, and AJAX-powered live updates. The tool includes comprehensive validation, error handling, responsive design, and detailed statistics during operation.

## Features

- 🎨 **Modern UI Design** - Sleek dark theme with red accents and glassmorphism effects
- 📊 **Live Tracking** - Real-time statistics during the bombing process
- ⚡ **Real-time Updates** - See each message status as it's sent
- 📱 **Responsive Design** - Works on desktop and mobile devices
- 🔥 **Brutal Performance** - Optimized for maximum effectiveness
- 🛡️ **Security Focused** - Built-in validation and error handling
- 🌐 **Proxy Support** - Rotate through proxies for enhanced anonymity

## Requirements

- PHP 7.0 or higher
- Apache web server (XAMPP recommended)
- cURL extension enabled
- Internet connection

## Installation with XAMPP

1. **Install XAMPP**:
   - Download from [https://www.apachefriends.org/index.html](https://www.apachefriends.org/index.html)
   - Install with default settings

2. **Set up the project**:
   - Start XAMPP Control Panel
   - Start Apache service
   - Copy all files to `C:\xampp\htdocs\bomb3r\`

3. **Access the tool**:
   - Open your browser
   - Navigate to `http://localhost/bomb3r/`

## Usage

1. Enter the target phone number (10 digits, without +91)
2. Set the number of SMS to send (1-200)
3. Adjust delay between messages (minimum 0.1 seconds)
4. Optionally enable proxy rotation (requires proxies.txt file)
5. Click "START BRUTAL BOMBING"
6. Monitor live statistics during the process
7. View detailed results for each message in real-time
8. View final results when complete

## Proxy Support

BrutalBomber now supports proxy rotation for enhanced anonymity:

1. **Create a proxies.txt file** in the project root directory
2. **Add proxies** in one of these formats:
   - `ip:port` (e.g., `192.168.1.1:8080`)
   - `ip:port:username:password` (e.g., `10.0.0.1:3128:user:pass`)
3. **Enable proxy rotation** by checking the "Use Proxies" checkbox in the form
4. **Proxies will be randomly selected** for each request

Example proxies.txt file:
```
# Proxy list for BrutalBomber
192.168.1.1:8080
10.0.0.1:3128:user:pass
172.16.0.1:8888
```

## Real-time Tracking

The new AJAX implementation provides real-time updates:
- See each message status immediately as it's sent
- View success/failure for each API call
- Watch counters update in real-time
- Detailed table showing API service, status, proxy used, and timestamp

## Disclaimer

⚠️ **This tool is for educational purposes only.**

- Do not use this tool to harass or spam others
- Only test on numbers you own or have explicit permission to test
- The creators are not responsible for any misuse
- Unauthorized use may be illegal in your jurisdiction

## Files

- `brutal_bomber_ajax.php` - Main application file with real-time updates
- `config.php` - Configuration settings
- `apidata.json` - API endpoints for sending SMS
- `proxies.txt` - Proxy list for rotation (optional)
- `index.php` - Redirects to main application
- `install.bat` - Automated installation script
- `start.bat` - Launch script for XAMPP
- `test_php.php` - Environment testing script
- `status.php` - Server status checker
- `README.md` - This file

## Troubleshooting

If you encounter issues:

1. Ensure Apache is running in XAMPP
2. Check that all files are in the correct directory
3. Verify PHP cURL extension is enabled
4. Confirm apidata.json is readable by the web server
5. If using proxies, ensure proxies.txt exists and has valid proxies

## Credits

- Created by **Bruttt**
- Version: v2.0.0
- Based on the original Reno Bomber concept

---

**Remember: Use responsibly and ethically!**