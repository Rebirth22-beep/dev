-- Al-Ghani ERP PostgreSQL initialization.
-- This script runs once when the postgres data volume is first created.
-- Safe defaults only. Real schema lives in Laravel migrations.

-- Recommended extensions for full-text search and UUID helpers.
CREATE EXTENSION IF NOT EXISTS "pg_trgm";
CREATE EXTENSION IF NOT EXISTS "citext";

-- Sane default time zone. Adjust per deployment in settings.
SET TIMEZONE TO 'Asia/Karachi';
