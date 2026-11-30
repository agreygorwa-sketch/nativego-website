-- NativeGo — MySQL schema (XAMPP / MariaDB)
-- Run once: mysql -u root nativego < database.sql
-- This is the same SCHEMA_MYSQL the Flask app uses. The demo accounts are
-- already seeded in the Mac database; do NOT re-seed them here.
-- Tables: users, providers, requests, reviews, favorites, activity_log,
--         messages, request_messages, reports, verification_docs.

CREATE TABLE IF NOT EXISTS users(
  id INT AUTO_INCREMENT PRIMARY KEY, name TEXT NOT NULL, email TEXT UNIQUE NOT NULL,
  password TEXT NOT NULL, role TEXT NOT NULL DEFAULT 'tourist',
  active INTEGER NOT NULL DEFAULT 1, created_at TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS providers(
  id INT AUTO_INCREMENT PRIMARY KEY, user_id INTEGER, business_name TEXT NOT NULL,
  category TEXT NOT NULL, location TEXT NOT NULL, description TEXT NOT NULL,
  price_per_day INTEGER NOT NULL, phone TEXT NOT NULL,
  verified INTEGER NOT NULL DEFAULT 0,
  available INTEGER NOT NULL DEFAULT 1,
  availability_days VARCHAR(255) NOT NULL DEFAULT '',
  availability_note VARCHAR(255) NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS requests(
  id INT AUTO_INCREMENT PRIMARY KEY, tourist_id INTEGER NOT NULL, provider_id INTEGER NOT NULL,
  date TEXT NOT NULL, guests INTEGER NOT NULL, notes VARCHAR(1000) NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'pending', created_at TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS reviews(
  id INT AUTO_INCREMENT PRIMARY KEY, provider_id INTEGER NOT NULL, tourist_id INTEGER NOT NULL,
  rating INTEGER NOT NULL, comment TEXT NOT NULL, created_at TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS favorites(
  user_id INTEGER NOT NULL, provider_id INTEGER NOT NULL,
  PRIMARY KEY(user_id, provider_id));
CREATE TABLE IF NOT EXISTS activity_log(
  id INT AUTO_INCREMENT PRIMARY KEY, actor TEXT NOT NULL, action TEXT NOT NULL,
  detail VARCHAR(1000) NOT NULL DEFAULT '', created_at TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS messages(
  id INT AUTO_INCREMENT PRIMARY KEY, name TEXT NOT NULL, email TEXT NOT NULL,
  subject TEXT NOT NULL, message TEXT NOT NULL, created_at TEXT NOT NULL,
  `read` INTEGER NOT NULL DEFAULT 0);
CREATE TABLE IF NOT EXISTS request_messages(
  id INT AUTO_INCREMENT PRIMARY KEY, request_id INTEGER NOT NULL, sender_id INTEGER NOT NULL,
  sender_role TEXT NOT NULL, body TEXT NOT NULL, created_at TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS reports(
  id INT AUTO_INCREMENT PRIMARY KEY, reporter_id INTEGER NOT NULL, provider_id INTEGER NOT NULL,
  reason TEXT NOT NULL, details TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'open',
  action VARCHAR(255) NOT NULL DEFAULT '', created_at TEXT NOT NULL,
  resolved_at VARCHAR(255) NOT NULL DEFAULT '');
CREATE TABLE IF NOT EXISTS verification_docs(
  id INT AUTO_INCREMENT PRIMARY KEY, provider_id INTEGER NOT NULL, doc_type TEXT NOT NULL,
  filename TEXT NOT NULL, original_name TEXT NOT NULL, uploaded_at TEXT NOT NULL);
