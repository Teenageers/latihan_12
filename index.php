<?php
// Tiga baris ini akan memastikan semua error ditampilkan
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1); // Tambahan untuk error startup
// ---
include 'koneksi.php';

// Ambil NIM untuk profil aktif
$nim = isset($_GET['nim']) ? mysqli_real_escape_string($conn, $_GET['nim']) : '2024081029';

// Ambil data user aktif
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE nim = '$nim'"));
if (!$user) die("Profil tidak ditemukan!");

// Ambil semua daftar user untuk dropdown ganti profil
$all_users = mysqli_query($conn, "SELECT nim, nama FROM users ORDER BY nama");

// Query data untuk section
$biodata    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM biodata WHERE nim = '$nim'"));
$pendidikan = mysqli_query($conn, "SELECT * FROM pendidikan WHERE nim = '$nim'");
$pengalaman = mysqli_query($conn, "SELECT * FROM pengalaman WHERE nim = '$nim'");
$keahlian   = mysqli_query($conn, "SELECT * FROM keahlian WHERE nim = '$nim'");
$publikasi  = mysqli_query($conn, "SELECT * FROM publikasi WHERE nim = '$nim'");
$aside_items = mysqli_query($conn, "SELECT * FROM aside WHERE nim = '$nim'");
$footer_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM footer WHERE nim = '$nim'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa - <?= $user['nama'] ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.3.4/tsparticles.bundle.min.js"></script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap');

:root {
    --primary: #6366f1;
    --primary-dark: #4f46e5;
    --primary-light: #818cf8;
    --secondary: #8b5cf6;
    --accent: #10b981;
    --accent-dark: #059669;
    --dark: #0f172a;
    --darker: #0a0f1e;
    --dark-light: #1e293b;
    --light: #f1f5f9;
    --gray: #94a3b8;
    --gray-light: #cbd5e1;
    --success: #22d3ee;
    --warning: #f59e0b;
    --gradient: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #10b981 100%);
    --gradient-dark: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #059669 100%);
    --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    --hover-shadow: 0 15px 35px rgba(99, 102, 241, 0.2);
    --glow: 0 0 20px rgba(99, 102, 241, 0.3);
    --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

body {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: var(--light);
    min-height: 100vh;
    padding: 20px;
    gap: 20px;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow-x: hidden;
}

/* Background Effects */
#particles-js {
    position: fixed;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: -1;
    opacity: 0.6;
}

.glow-effect {
    position: fixed;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
    filter: blur(40px);
    z-index: -1;
    animation: float 20s infinite ease-in-out;
}

.glow-effect:nth-child(1) {
    top: 10%;
    left: 10%;
    background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
}

.glow-effect:nth-child(2) {
    bottom: 10%;
    right: 10%;
    background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
    animation-delay: -10s;
}

@keyframes float {
    0%, 100% {
        transform: translate(0, 0) rotate(0deg);
    }
    33% {
        transform: translate(30px, 30px) rotate(120deg);
    }
    66% {
        transform: translate(-20px, 40px) rotate(240deg);
    }
}

/* Floating Elements */
.floating-element {
    position: absolute;
    font-size: 2rem;
    color: rgba(99, 102, 241, 0.2);
    z-index: -1;
    animation: float-simple 15s infinite ease-in-out;
}

.floating-element:nth-child(1) { top: 15%; left: 5%; animation-delay: 0s; }
.floating-element:nth-child(2) { top: 25%; right: 10%; animation-delay: 3s; }
.floating-element:nth-child(3) { bottom: 20%; left: 15%; animation-delay: 6s; }
.floating-element:nth-child(4) { bottom: 30%; right: 5%; animation-delay: 9s; }

@keyframes float-simple {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(180deg); }
}

/* Header Styles */
header {
    display: flex;
    align-items: center;
    gap: 30px;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.9) 100%);
    padding: 30px 35px;
    border-radius: 25px;
    box-shadow: var(--card-shadow), var(--glow);
    position: relative;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(99, 102, 241, 0.2);
    overflow: hidden;
    transition: var(--transition);
}

header::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.1), transparent);
    transition: left 0.7s ease;
}

header:hover::before {
    left: 100%;
}

.profile-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 3px solid transparent;
    background: linear-gradient(135deg, var(--primary), var(--accent)) border-box;
    object-fit: cover;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    transition: var(--transition);
    position: relative;
    z-index: 1;
}

.profile-photo::after {
    content: '';
    position: absolute;
    top: -3px;
    left: -3px;
    right: -3px;
    bottom: -3px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), var(--accent));
    z-index: -1;
    animation: rotate 3s linear infinite;
    opacity: 0;
    transition: var(--transition);
}

.profile-photo:hover::after {
    opacity: 1;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.profile-photo:hover {
    transform: scale(1.08) rotate(5deg);
    box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
}

.header-right h1 {
    font-size: 2.4em;
    font-weight: 800;
    margin-bottom: 8px;
    background: var(--gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    display: inline-block;
}

.header-right h1::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0;
    height: 3px;
    background: var(--gradient);
    transition: width 0.6s ease;
}

header:hover .header-right h1::after {
    width: 100%;
}

.header-right p {
    color: var(--gray-light);
    font-size: 1.2em;
    font-weight: 500;
    position: relative;
    padding-left: 25px;
}

.header-right p::before {
    content: '👨‍🎓';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
}

/* User Switch Dropdown */
.user-switch {
    position: absolute;
    right: 25px;
    top: 25px;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);
    padding: 12px 20px;
    border-radius: 15px;
    font-size: 15px;
    cursor: pointer;
    border: 2px solid rgba(99, 102, 241, 0.3);
    outline: none;
    color: var(--light);
    font-weight: 600;
    box-shadow: var(--card-shadow);
    transition: var(--transition);
    min-width: 220px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23818cf8' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 20px center;
    background-size: 16px;
    padding-right: 50px;
}

.user-switch:hover {
    border-color: var(--primary);
    box-shadow: var(--hover-shadow), var(--glow);
    transform: translateY(-3px);
}

.user-switch option {
    background: var(--dark-light);
    color: var(--light);
    padding: 10px;
}

/* Admin Link */
.admin-link {
    position: absolute;
    right: 25px;
    bottom: 25px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    padding: 12px 24px;
    border-radius: 15px;
    font-size: 15px;
    text-decoration: none;
    color: white;
    transition: var(--transition);
    font-weight: 600;
    border: 2px solid transparent;
    box-shadow: var(--card-shadow);
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-link:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary) 100%);
    transform: translateY(-3px);
    box-shadow: var(--hover-shadow), 0 0 30px rgba(99, 102, 241, 0.5);
    border-color: rgba(255, 255, 255, 0.2);
}

/* Main Layout */
main {
    display: flex;
    gap: 30px;
    flex: 1;
    position: relative;
}

/* Navigation */
nav {
    flex-basis: 25%;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.9) 100%);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    padding: 30px;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(99, 102, 241, 0.2);
    transition: var(--transition);
}

nav:hover {
    transform: translateX(5px);
    box-shadow: var(--hover-shadow), var(--glow);
}

nav ul {
    list-style: none;
}

nav ul li {
    margin-bottom: 12px;
}

nav ul li a {
    text-decoration: none;
    color: var(--gray);
    font-weight: 600;
    font-size: 1em;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    border-radius: 15px;
    transition: var(--transition);
    border: 2px solid transparent;
    position: relative;
    overflow: hidden;
}

nav ul li a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.1), transparent);
    transition: left 0.6s ease;
}

nav ul li a:hover::before {
    left: 100%;
}

nav ul li a:hover {
    color: var(--light);
    border-color: rgba(99, 102, 241, 0.3);
    transform: translateX(10px);
    background: rgba(30, 41, 59, 0.7);
}

nav ul li a.active {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
    border: 2px solid rgba(255, 255, 255, 0.1);
}

nav ul li a.active i {
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

/* Section */
section {
    flex-basis: 50%;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.9) 100%);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    padding: 35px;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(99, 102, 241, 0.2);
    transition: var(--transition);
}

section:hover {
    box-shadow: var(--hover-shadow), var(--glow);
    transform: translateY(-5px);
}

section h2 {
    color: var(--light);
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 3px solid var(--dark-light);
    font-weight: 800;
    font-size: 1.6em;
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
}

section h2::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 100px;
    height: 3px;
    background: var(--gradient);
    border-radius: 3px;
}

.content-section {
    display: none;
    animation: fadeInUp 0.5s ease;
}

.content-section.active {
    display: block;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Biodata Section */
#biodata p {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.7) 100%);
    padding: 18px 25px;
    border-radius: 15px;
    margin-bottom: 15px;
    border-left: 4px solid var(--primary);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 15px;
    border: 1px solid rgba(99, 102, 241, 0.1);
    position: relative;
    overflow: hidden;
}

#biodata p::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 0;
    background: var(--gradient);
    transition: height 0.4s ease;
}

#biodata p:hover::before {
    height: 100%;
}

#biodata p:hover {
    transform: translateX(10px);
    border-color: var(--primary);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

#biodata p strong {
    min-width: 160px;
    color: var(--primary-light);
    font-weight: 700;
    font-size: 0.95em;
}

#biodata p span {
    color: var(--gray-light);
}

/* Cards */
.card-pengalaman, .card-publikasi {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.8) 100%);
    padding: 28px;
    border-radius: 20px;
    margin-bottom: 25px;
    border: 2px solid rgba(99, 102, 241, 0.1);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

.card-pengalaman::before, .card-publikasi::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--gradient);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}

.card-pengalaman:hover::before, .card-publikasi:hover::before {
    opacity: 0.1;
}

.card-pengalaman > *, .card-publikasi > * {
    position: relative;
    z-index: 1;
}

.card-pengalaman:hover, .card-publikasi:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--hover-shadow), var(--glow);
    border-color: var(--primary);
}

.card-pengalaman img, .card-publikasi img {
    width: 100%;
    max-width: 300px;
    border-radius: 15px;
    margin-bottom: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    transition: var(--transition);
    border: 2px solid transparent;
}

.card-pengalaman:hover img, .card-publikasi:hover img {
    transform: scale(1.05);
    border-color: var(--primary);
}

.card-pengalaman h3, .card-publikasi h3 {
    color: var(--light);
    margin-bottom: 15px;
    font-size: 1.3em;
    font-weight: 700;
    background: var(--gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.card-pengalaman p, .card-publikasi p {
    color: var(--gray);
    line-height: 1.6;
}

.card-publikasi a {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--primary-light);
    text-decoration: none;
    font-weight: 700;
    padding: 10px 20px;
    background: rgba(99, 102, 241, 0.1);
    border-radius: 10px;
    transition: var(--transition);
    margin-top: 15px;
    border: 2px solid transparent;
}

.card-publikasi a:hover {
    background: rgba(99, 102, 241, 0.2);
    transform: translateX(10px);
    border-color: var(--primary);
    box-shadow: 0 5px 15px rgba(99, 102, 241, 0.3);
}

/* Keahlian Section */
#keahlian ul {
    list-style: none;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}

#keahlian li {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.8) 100%);
    padding: 22px;
    border-radius: 18px;
    border: 2px solid rgba(22, 214, 238, 0.1);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}

#keahlian li::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(22, 214, 238, 0.1) 0%, transparent 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

#keahlian li:hover::before {
    opacity: 1;
}

#keahlian li:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 15px 35px rgba(22, 214, 238, 0.2);
    border-color: var(--success);
}

#keahlian li b {
    color: var(--success);
    display: block;
    margin-bottom: 8px;
    font-weight: 800;
    font-size: 1.1em;
}

#keahlian li span {
    color: var(--gray-light);
}

/* Aside */
aside {
    flex-basis: 25%;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.9) 100%);
    backdrop-filter: blur(15px);
    border-radius: 25px;
    padding: 30px;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(99, 102, 241, 0.2);
    transition: var(--transition);
}

aside:hover {
    transform: translateX(-5px);
    box-shadow: var(--hover-shadow), var(--glow);
}

aside h3 {
    color: var(--light);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid var(--dark-light);
    font-weight: 800;
    font-size: 1.4em;
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
}

aside h3::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 80px;
    height: 3px;
    background: var(--gradient);
    border-radius: 3px;
}

.hobi-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.hobi-item {
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(15, 23, 42, 0.9) 100%);
    color: var(--light);
    border-radius: 15px;
    padding: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    border: 2px solid rgba(99, 102, 241, 0.2);
    text-align: center;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.hobi-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--gradient);
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: 0;
}

.hobi-item > * {
    position: relative;
    z-index: 1;
}

.hobi-item i {
    font-size: 1.5em;
    color: var(--primary-light);
    transition: var(--transition);
}

.hobi-item:hover {
    transform: translateY(-8px) scale(1.05);
    border-color: transparent;
    box-shadow: var(--hover-shadow), 0 0 25px rgba(99, 102, 241, 0.4);
}

.hobi-item:hover::before {
    opacity: 0.2;
}

.hobi-item:hover i {
    color: white;
    animation: spin 1s ease-in-out;
}

@keyframes spin {
    0% { transform: rotate(0deg) scale(1); }
    50% { transform: rotate(180deg) scale(1.3); }
    100% { transform: rotate(360deg) scale(1); }
}

/* Footer */
footer {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    align-items: center;
    background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);
    color: white;
    padding: 30px 35px;
    border-radius: 25px;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(99, 102, 241, 0.2);
    position: relative;
    overflow: hidden;
    transition: var(--transition);
}

footer:hover {
    box-shadow: var(--hover-shadow), var(--glow);
    transform: translateY(-5px);
}

.social-media {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.social-media a {
    color: white;
    text-decoration: none;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.2) 0%, rgba(139, 92, 246, 0.2) 100%);
    padding: 12px 22px;
    border-radius: 15px;
    transition: var(--transition);
    font-size: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 2px solid rgba(99, 102, 241, 0.3);
    position: relative;
    overflow: hidden;
}

.social-media a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    transition: left 0.6s ease;
}

.social-media a:hover::before {
    left: 100%;
}

.social-media a:hover {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
    border-color: transparent;
}

.footer-center {
    text-align: center;
    font-weight: 700;
    font-size: 1.2em;
    opacity: 0.9;
    position: relative;
}

.footer-center::after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 3px;
    background: var(--gradient);
    border-radius: 3px;
}

.footer-right {
    text-align: right;
    font-weight: 800;
    font-style: italic;
    color: var(--primary-light);
    font-size: 1.1em;
    position: relative;
}

.footer-right::before {
    content: '"';
    color: var(--accent);
    font-size: 2em;
    position: absolute;
    left: -15px;
    top: -10px;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5em;
    cursor: pointer;
    transition: var(--transition);
    border: 2px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
    z-index: 1000;
    opacity: 0;
    transform: translateY(100px);
}

.back-to-top.show {
    opacity: 1;
    transform: translateY(0);
}

.back-to-top:hover {
    transform: translateY(-10px) scale(1.1);
    box-shadow: 0 15px 35px rgba(99, 102, 241, 0.6);
    border-color: rgba(255, 255, 255, 0.3);
}

/* Notification Badge */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    color: white;
    padding: 15px 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 1000;
    transform: translateX(200%);
    transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.notification.show {
    transform: translateX(0);
}

/* Responsive */
@media (max-width: 1200px) {
    #keahlian ul {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
}

@media (max-width: 992px) {
    main {
        flex-direction: column;
    }
    
    nav, section, aside {
        flex-basis: 100%;
    }
    
    #keahlian ul {
        grid-template-columns: 1fr;
    }
    
    .hobi-container {
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    }
}

@media (max-width: 768px) {
    body {
        padding: 15px;
    }
    
    header {
        flex-direction: column;
        text-align: center;
        padding: 25px;
        gap: 20px;
    }
    
    .user-switch, .admin-link {
        position: static;
        margin-top: 15px;
        width: 100%;
    }
    
    .user-switch {
        min-width: unset;
    }
    
    footer {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 25px;
    }
    
    .social-media {
        justify-content: center;
    }
    
    .footer-right {
        text-align: center;
    }
    
    .back-to-top {
        width: 50px;
        height: 50px;
        bottom: 20px;
        right: 20px;
    }
}

@media (max-width: 480px) {
    :root {
        font-size: 14px;
    }
    
    header, nav, section, aside, footer {
        padding: 20px;
    }
    
    .profile-photo {
        width: 100px;
        height: 100px;
    }
    
    .hobi-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Scrollbar Styling */
::-webkit-scrollbar {
    width: 12px;
}

::-webkit-scrollbar-track {
    background: var(--dark);
    border-radius: 6px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    border-radius: 6px;
    border: 3px solid var(--dark);
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary) 100%);
}

/* Selection Styling */
::selection {
    background: rgba(99, 102, 241, 0.3);
    color: white;
}

/* Focus Outline */
*:focus {
    outline: 2px solid var(--primary);
    outline-offset: 2px;
}

/* Loading Animation */
.loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--dark);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    transition: opacity 0.5s ease;
}

.loader.hidden {
    opacity: 0;
    pointer-events: none;
}

.loader-spinner {
    width: 80px;
    height: 80px;
    border: 5px solid transparent;
    border-top: 5px solid var(--primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Text Animations */
.text-gradient {
    background: var(--gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Pulse Animation */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.pulse {
    animation: pulse 2s infinite;
}

/* Shine Effect */
.shine {
    position: relative;
    overflow: hidden;
}

.shine::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        to bottom right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.1) 50%,
        rgba(255, 255, 255, 0) 100%
    );
    transform: rotate(30deg);
    transition: all 0.6s ease;
}

.shine:hover::after {
    left: 100%;
}
</style>
</head>

<body>
<!-- Loading Animation -->
<div class="loader" id="loader">
    <div class="loader-spinner"></div>
</div>

<!-- Background Glow Effects -->
<div class="glow-effect"></div>
<div class="glow-effect"></div>

<!-- Floating Elements -->
<div class="floating-element"><i class="fas fa-code"></i></div>
<div class="floating-element"><i class="fas fa-graduation-cap"></i></div>
<div class="floating-element"><i class="fas fa-briefcase"></i></div>
<div class="floating-element"><i class="fas fa-star"></i></div>

<!-- Particles Container -->
<div id="particles-js"></div>

<!-- Notification -->
<div class="notification" id="notification">
    <i class="fas fa-check-circle"></i>
    <span>Selamat datang di profil <?= $user['nama'] ?>!</span>
</div>

<header>
    <img src="foto/<?= $user['foto'] ?>" class="profile-photo" alt="<?= $user['nama'] ?>">

    <div class="header-right">
        <h1>Profil Mahasiswa</h1>
        <p><?= $user['nama'] ?></p>
    </div>

    <!-- Dropdown pilih user -->
    <form method="GET">
        <select name="nim" class="user-switch" onchange="this.form.submit()">
            <?php while($u = mysqli_fetch_assoc($all_users)): ?>
                <option value="<?= $u['nim'] ?>" <?=($u['nim']==$nim?'selected':'')?>>
                    <?= $u['nama'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <a href="admin.php" class="admin-link">
        <i class="fas fa-cog"></i>
        <span>Admin Dashboard</span>
    </a>
</header>

<main>
<nav>
<ul>
    <li><a href="#biodata" class="nav-link active">
        <i class="fas fa-user"></i>
        <span>Biodata</span>
    </a></li>
    <li><a href="#pendidikan" class="nav-link">
        <i class="fas fa-graduation-cap"></i>
        <span>Pendidikan</span>
    </a></li>
    <li><a href="#pengalaman" class="nav-link">
        <i class="fas fa-briefcase"></i>
        <span>Pengalaman</span>
    </a></li>
    <li><a href="#keahlian" class="nav-link">
        <i class="fas fa-cogs"></i>
        <span>Keahlian</span>
    </a></li>
    <li><a href="#publikasi" class="nav-link">
        <i class="fas fa-book"></i>
        <span>Publikasi</span>
    </a></li>
</ul>
</nav>

<section>
    <!-- Biodata -->
    <div id="biodata" class="content-section active">
        <h2><i class="fas fa-id-card"></i> Biodata</h2>
        <?php if ($biodata): ?>
            <p><strong>NIM:</strong> <span><?= htmlspecialchars($biodata['nim']) ?></span></p>
            <p><strong>Nama:</strong> <span><?= htmlspecialchars($user['nama']) ?></span></p>
            <p><strong>Agama:</strong> <span><?= htmlspecialchars($biodata['agama']) ?></span></p>
            <p><strong>Tanggal Lahir:</strong> 
                <span>
                <?php 
                    echo empty($biodata['tanggal_lahir']) || $biodata['tanggal_lahir'] == '0000-00-00' 
                        ? 'Data belum ada' 
                        : date('d F Y', strtotime($biodata['tanggal_lahir'])); 
                ?>
                </span>
            </p>
            <p><strong>Tempat Lahir:</strong> <span><?= htmlspecialchars($biodata['tempat_lahir']) ?></span></p>
        <?php else: ?>
            <p style="color: var(--gray); padding: 20px; text-align: center; background: rgba(30, 41, 59, 0.5); border-radius: 15px;">
                <i class="fas fa-info-circle"></i> Data biodata belum tersedia.
            </p>
        <?php endif; ?>
    </div>

    <!-- Pendidikan -->
    <div id="pendidikan" class="content-section">
        <h2><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</h2>
        <?php if(mysqli_num_rows($pendidikan) > 0): ?>
            <?php while($row=mysqli_fetch_assoc($pendidikan)): ?>
                <div class="card-pengalaman">
                    <h3><?= htmlspecialchars($row['judul']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: var(--gray); padding: 20px; text-align: center; background: rgba(30, 41, 59, 0.5); border-radius: 15px;">
                <i class="fas fa-info-circle"></i> Belum ada data pendidikan.
            </p>
        <?php endif; ?>
    </div>

    <!-- Pengalaman -->
    <div id="pengalaman" class="content-section">
        <h2><i class="fas fa-briefcase"></i> Pengalaman</h2>
        <?php if(mysqli_num_rows($pengalaman) > 0): ?>
            <?php while($row=mysqli_fetch_assoc($pengalaman)): ?>
                <div class="card-pengalaman">
                    <?php if(!empty($row['gambar'])): ?>
                        <img src="foto/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                    <?php endif; ?>
                    <div>
                        <h3><?= htmlspecialchars($row['judul']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: var(--gray); padding: 20px; text-align: center; background: rgba(30, 41, 59, 0.5); border-radius: 15px;">
                <i class="fas fa-info-circle"></i> Belum ada data pengalaman.
            </p>
        <?php endif; ?>
    </div>

    <!-- Keahlian -->
    <div id="keahlian" class="content-section">
        <h2><i class="fas fa-cogs"></i> Keahlian</h2>
        <?php if(mysqli_num_rows($keahlian) > 0): ?>
            <ul>
                <?php while($row=mysqli_fetch_assoc($keahlian)): ?>
                    <li>
                        <b><?= htmlspecialchars($row['judul']) ?></b>
                        <span><?= htmlspecialchars($row['isi']) ?></span>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p style="color: var(--gray); padding: 20px; text-align: center; background: rgba(30, 41, 59, 0.5); border-radius: 15px;">
                <i class="fas fa-info-circle"></i> Belum ada data keahlian.
            </p>
        <?php endif; ?>
    </div>

    <!-- Publikasi -->
    <div id="publikasi" class="content-section">
        <h2><i class="fas fa-book"></i> Publikasi</h2>
        <?php if(mysqli_num_rows($publikasi) > 0): ?>
            <?php while($row=mysqli_fetch_assoc($publikasi)): ?>
                <div class="card-publikasi">
                    <?php if(!empty($row['gambar'])): ?>
                        <img src="foto/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                    <?php endif; ?>
                    <div>
                        <h3><?= htmlspecialchars($row['judul']) ?></h3>
                        <p>Oleh <?= htmlspecialchars($row['penulis']) ?></p>
                        <?php if(!empty($row['link'])): ?>
                            <a href="<?= htmlspecialchars($row['link']) ?>" target="_blank">
                                <i class="fas fa-external-link-alt"></i>
                                <span>Baca Selengkapnya</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: var(--gray); padding: 20px; text-align: center; background: rgba(30, 41, 59, 0.5); border-radius: 15px;">
                <i class="fas fa-info-circle"></i> Belum ada data publikasi.
            </p>
        <?php endif; ?>
    </div>
</section>

<aside>
    <h3><i class="fas fa-star"></i> Hobi</h3>
    <div class="hobi-container">
        <?php if(mysqli_num_rows($aside_items) > 0): ?>
            <?php while($row=mysqli_fetch_assoc($aside_items)): ?>
                <button class="hobi-item">
                    <i class="fa-solid fa-star"></i>
                    <span><?= htmlspecialchars($row['judul']) ?></span>
                </button>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color: var(--gray); padding: 15px; text-align: center; background: rgba(30, 41, 59, 0.5); border-radius: 15px; grid-column: 1 / -1;">
                <i class="fas fa-info-circle"></i> Belum ada data hobi.
            </p>
        <?php endif; ?>
    </div>
</aside>
</main>

<footer>
    <div class="social-media">
        <?php if($footer_data): ?>
            <?php if(!empty($footer_data['github'])): ?>
                <a href="<?= htmlspecialchars($footer_data['github']) ?>" target="_blank">
                    <i class="fab fa-github"></i>
                    <span>GitHub</span>
                </a>
            <?php endif; ?>
            <?php if(!empty($footer_data['instagram'])): ?>
                <a href="<?= htmlspecialchars($footer_data['instagram']) ?>" target="_blank">
                    <i class="fab fa-instagram"></i>
                    <span>Instagram</span>
                </a>
            <?php endif; ?>
            <?php if(!empty($footer_data['website_name'])): ?>
                <a href="<?= htmlspecialchars($footer_data['website_name']) ?>" target="_blank">
                    <i class="fas fa-globe"></i>
                    <span>Website</span>
                </a>
            <?php endif; ?>
        <?php else: ?>
            <p style="color: var(--gray); grid-column: 1 / -1; text-align: center; padding: 15px; background: rgba(30, 41, 59, 0.5); border-radius: 15px;">
                <i class="fas fa-info-circle"></i> Tidak ada data footer.
            </p>
        <?php endif; ?>
    </div>

    <div class="footer-center">© <?= date('Y') ?> Profil Mahasiswa</div>
    <div class="footer-right"><?= $footer_data['tagline'] ?? 'Happy Coding!' ?></div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</div>

<script>
// Wait for page to load
window.addEventListener('load', function() {
    // Hide loader
    setTimeout(() => {
        document.getElementById('loader').classList.add('hidden');
    }, 800);
    
    // Show welcome notification
    setTimeout(() => {
        const notification = document.getElementById('notification');
        notification.classList.add('show');
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 4000);
    }, 1000);
    
    // Initialize particles
    initParticles();
    
    // Initialize floating elements
    initFloatingElements();
    
    // Initialize scroll animations
    initScrollAnimations();
});

// Navigation functionality
const links = document.querySelectorAll(".nav-link");
const sections = document.querySelectorAll(".content-section");

links.forEach(link => {
    link.onclick = (e) => {
        e.preventDefault();
        
        // Remove active class from all links and sections
        links.forEach(a => a.classList.remove("active"));
        sections.forEach(s => s.classList.remove("active"));
        
        // Add active class to clicked link and corresponding section
        link.classList.add("active");
        document.querySelector(link.getAttribute("href")).classList.add("active");
        
        // Smooth scroll for mobile
        if (window.innerWidth <= 768) {
            document.querySelector(link.getAttribute("href")).scrollIntoView({
                behavior: 'smooth'
            });
        }
        
        // Add click animation
        link.style.transform = 'scale(0.95)';
        setTimeout(() => {
            link.style.transform = '';
        }, 200);
    }
});

// Back to Top Button
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        backToTop.classList.add('show');
    } else {
        backToTop.classList.remove('show');
    }
});

backToTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Hover effects for biodata items
document.querySelectorAll('#biodata p').forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.transform = 'translateX(10px)';
    });
    
    item.addEventListener('mouseleave', function() {
        this.style.transform = 'translateX(0)';
    });
});

// Hobby items click effect
document.querySelectorAll('.hobi-item').forEach(item => {
    item.addEventListener('click', function() {
        const text = this.querySelector('span').textContent;
        
        // Create a notification
        const notification = document.getElementById('notification');
        notification.querySelector('span').textContent = `Hobi: ${text}`;
        notification.classList.add('show');
        
        setTimeout(() => {
            notification.classList.remove('show');
        }, 2000);
        
        // Add click animation
        this.style.transform = 'scale(0.9)';
        setTimeout(() => {
            this.style.transform = '';
        }, 300);
    });
});

// Particles.js Configuration
function initParticles() {
    particlesJS("particles-js", {
        particles: {
            number: {
                value: 80,
                density: {
                    enable: true,
                    value_area: 800
                }
            },
            color: {
                value: ["#6366f1", "#8b5cf6", "#10b981"]
            },
            shape: {
                type: "circle",
                stroke: {
                    width: 0,
                    color: "#000000"
                }
            },
            opacity: {
                value: 0.3,
                random: true,
                anim: {
                    enable: true,
                    speed: 1,
                    opacity_min: 0.1,
                    sync: false
                }
            },
            size: {
                value: 3,
                random: true,
                anim: {
                    enable: true,
                    speed: 2,
                    size_min: 0.1,
                    sync: false
                }
            },
            line_linked: {
                enable: true,
                distance: 150,
                color: "#6366f1",
                opacity: 0.2,
                width: 1
            },
            move: {
                enable: true,
                speed: 1,
                direction: "none",
                random: true,
                straight: false,
                out_mode: "out",
                bounce: false,
                attract: {
                    enable: false,
                    rotateX: 600,
                    rotateY: 1200
                }
            }
        },
        interactivity: {
            detect_on: "canvas",
            events: {
                onhover: {
                    enable: true,
                    mode: "grab"
                },
                onclick: {
                    enable: true,
                    mode: "push"
                },
                resize: true
            },
            modes: {
                grab: {
                    distance: 140,
                    line_linked: {
                        opacity: 0.5
                    }
                },
                push: {
                    particles_nb: 4
                }
            }
        },
        retina_detect: true
    });
}

// Floating elements animation
function initFloatingElements() {
    const elements = document.querySelectorAll('.floating-element');
    elements.forEach((element, index) => {
        // Randomize animation
        const duration = 15 + Math.random() * 10;
        const delay = Math.random() * 5;
        element.style.animation = `float-simple ${duration}s infinite ease-in-out ${delay}s`;
    });
}

// Scroll animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all cards and sections
    document.querySelectorAll('.card-pengalaman, .card-publikasi, #keahlian li').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

// Add ripple effect to buttons
document.querySelectorAll('.hobi-item, .social-media a, .admin-link').forEach(button => {
    button.addEventListener('click', function(e) {
        const x = e.clientX - e.target.getBoundingClientRect().left;
        const y = e.clientY - e.target.getBoundingClientRect().top;
        
        const ripple = document.createElement('span');
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});

// Add CSS for ripple effect
const style = document.createElement('style');
style.textContent = `
    .ripple {
        position: absolute;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 50%;
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        width: 100px;
        height: 100px;
        margin-left: -50px;
        margin-top: -50px;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
    // Number keys 1-5 for navigation
    if (e.key >= '1' && e.key <= '5' && e.ctrlKey) {
        e.preventDefault();
        const index = parseInt(e.key) - 1;
        const links = document.querySelectorAll('.nav-link');
        if (links[index]) {
            links[index].click();
        }
    }
    
    // Escape key to close notifications
    if (e.key === 'Escape') {
        document.getElementById('notification').classList.remove('show');
    }
    
    // Space bar to scroll down
    if (e.key === ' ' && !e.target.matches('input, textarea, select')) {
        e.preventDefault();
        window.scrollBy({
            top: window.innerHeight * 0.8,
            behavior: 'smooth'
        });
    }
});

// Add tooltips to navigation
document.querySelectorAll('.nav-link').forEach(link => {
    const text = link.querySelector('span').textContent;
    link.title = `Lihat ${text} (Ctrl+${Array.from(link.parentNode.parentNode.children).indexOf(link.parentNode) + 1})`;
});

// Add mouse follower effect
const mouseFollower = document.createElement('div');
mouseFollower.style.cssText = `
    position: fixed;
    width: 20px;
    height: 20px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.3) 0%, transparent 70%);
    border-radius: 50%;
    pointer-events: none;
    z-index: 9999;
    transform: translate(-50%, -50%);
    transition: transform 0.1s ease;
`;
document.body.appendChild(mouseFollower);

document.addEventListener('mousemove', (e) => {
    mouseFollower.style.left = e.clientX + 'px';
    mouseFollower.style.top = e.clientY + 'px';
});

// Hide mouse follower when not needed
document.addEventListener('mouseleave', () => {
    mouseFollower.style.opacity = '0';
});

document.addEventListener('mouseenter', () => {
    mouseFollower.style.opacity = '1';
});

// Add click animation to cards
document.querySelectorAll('.card-pengalaman, .card-publikasi').forEach(card => {
    card.style.cursor = 'pointer';
    card.addEventListener('click', function() {
        this.style.transform = 'scale(0.98)';
        setTimeout(() => {
            this.style.transform = '';
        }, 200);
    });
});

// Add typing effect to header
const headerName = document.querySelector('.header-right p');
const originalName = headerName.textContent;
let nameIndex = 0;

function typeWriter() {
    if (nameIndex < originalName.length) {
        headerName.textContent = originalName.substring(0, nameIndex + 1);
        nameIndex++;
        setTimeout(typeWriter, 50);
    }
}

// Start typing effect after page load
setTimeout(typeWriter, 1500);

// Add parallax effect to background elements
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const rate = scrolled * -0.5;
    
    document.querySelectorAll('.floating-element').forEach((element, index) => {
        element.style.transform = `translateY(${rate * (index + 1) * 0.1}px)`;
    });
});
</script>

</body>
</html>