# Holy Vulnerable Web Application (HVWA)
HVWA (Holy Vulnerable Web Application) is a deliberately insecure web application built with PHP 8.3 + Apache + MySQL for learning and teaching web security. It provides a hands-on platform where students and developers can explore common web vulnerabilities, understand how they are exploited, and learn how to properly mitigate them.

The application is structured with multiple security levels for each vulnerability, ranging from intentionally insecure implementations to properly secured versions. This progression helps learners compare weak protections against stronger defensive techniques and understand why certain approaches fail while others succeed.

Inspired by DVWA

## WARNING
This application is intentionally vulnerable.

DO NOT deploy this in production.
Only run it inside a controlled lab environment (Docker recommended).

## Purpose
HVWA is designed to help students:
- Understand common web vulnerabilities
- Learn how attacks work
- Compare insecure vs secure implementations
- Practice exploitation in a safe environment
- Learn defensive coding techniques

## Implemented Vulnerabilities
- SQL Injection
- Reflected XSS
- Stored XSS
- Brute Force Login
- File Upload
- Command Injection
- CSRF
- File Inclusion (LFI)
- IDOR (Insecure Direct Object Reference)

## Installation (Docker)
1. Requirements
- Docker
- Docker Compose

Check installation:
`docker --version`
`docker compose version`
If not installed, do:
`sudo apt update`
`sudo apt install -y docker.io docker-compose-plugin`
`sudo systemctl enable docker`
`sudo systemctl start docker`
`sudo usermod -aG docker $USER`

2. Clone the Repository
`git clone https://github.com/Jodi-Therson/hvwa.git`
`cd hvwa`
3. Build and Run
`docker compose up -d --build`
4. Access HVWA
Open your browser:
`http://localhost:8080`

## Default Database Configuration
Inside docker-compose.yml:
- Database: hvwa
- Username: hvwa_user
- Password: hvwa_pass
- Root Password: rootpassword

## Security Notice
HVWA intentionally:
- Exposes vulnerabilities
- May allow remote code execution
- Allows file upload attacks
- Allows SQL injection
- Allows authentication bypass

Run it only:
- In Docker
- On a local machine
- Inside a VM
- In an isolated lab network