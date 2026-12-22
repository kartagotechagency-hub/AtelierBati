-- 003_quotes_contacts.sql
CREATE TABLE IF NOT EXISTS customers (
    id SERIAL PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NULL,
    phone VARCHAR(50) NULL,
    preferred_language VARCHAR(5) NOT NULL DEFAULT 'fr',
    preferred_contact_method VARCHAR(30) NULL,
    address TEXT NULL,
    city VARCHAR(120) NULL,
    governorate VARCHAR(120) NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_customers_email ON customers(email);
CREATE INDEX IF NOT EXISTS idx_customers_phone ON customers(phone);

CREATE TABLE IF NOT EXISTS quote_requests (
    id SERIAL PRIMARY KEY,
    reference VARCHAR(40) NOT NULL UNIQUE,
    customer_id INT NULL REFERENCES customers(id) ON DELETE SET NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'new',
    locale VARCHAR(5) NOT NULL DEFAULT 'fr',
    building_type VARCHAR(80) NULL,
    property_status VARCHAR(80) NULL,
    surface_m2 NUMERIC(10,2) NULL,
    rooms_count INT NULL,
    governorate VARCHAR(120) NULL,
    city VARCHAR(120) NULL,
    address TEXT NULL,
    map_location TEXT NULL,
    desired_start_date DATE NULL,
    budget_min NUMERIC(12,2) NULL,
    budget_max NUMERIC(12,2) NULL,
    budget_unknown BOOLEAN NOT NULL DEFAULT FALSE,
    description TEXT NOT NULL,
    source VARCHAR(50) NOT NULL DEFAULT 'website',
    admin_notified_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_quote_requests_status ON quote_requests(status);
CREATE INDEX IF NOT EXISTS idx_quote_requests_created_at ON quote_requests(created_at DESC);
CREATE INDEX IF NOT EXISTS idx_quote_requests_customer ON quote_requests(customer_id);

CREATE TABLE IF NOT EXISTS quote_request_services (
    id SERIAL PRIMARY KEY,
    quote_request_id INT NOT NULL REFERENCES quote_requests(id) ON DELETE CASCADE,
    service_id INT NULL REFERENCES services(id) ON DELETE SET NULL,
    service_name VARCHAR(180) NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_quote_request_services_quote ON quote_request_services(quote_request_id);

CREATE TABLE IF NOT EXISTS quote_attachments (
    id SERIAL PRIMARY KEY,
    quote_request_id INT NOT NULL REFERENCES quote_requests(id) ON DELETE CASCADE,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    mime_type VARCHAR(120) NOT NULL,
    file_size INT NOT NULL,
    storage_path VARCHAR(500) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_quote_attachments_quote ON quote_attachments(quote_request_id);

CREATE TABLE IF NOT EXISTS quote_status_history (
    id SERIAL PRIMARY KEY,
    quote_request_id INT NOT NULL REFERENCES quote_requests(id) ON DELETE CASCADE,
    old_status VARCHAR(40) NULL,
    new_status VARCHAR(40) NOT NULL,
    note TEXT NULL,
    changed_by_user_id INT NULL REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_quote_status_history_quote ON quote_status_history(quote_request_id, created_at DESC);

CREATE TABLE IF NOT EXISTS quote_notes (
    id SERIAL PRIMARY KEY,
    quote_request_id INT NOT NULL REFERENCES quote_requests(id) ON DELETE CASCADE,
    user_id INT NULL REFERENCES users(id) ON DELETE SET NULL,
    note TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_quote_notes_quote ON quote_notes(quote_request_id, created_at DESC);

CREATE TABLE IF NOT EXISTS contact_messages (
    id SERIAL PRIMARY KEY,
    locale VARCHAR(5) NOT NULL DEFAULT 'fr',
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NULL,
    phone VARCHAR(50) NULL,
    subject VARCHAR(200) NULL,
    message TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'new',
    ip_address VARCHAR(64) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS email_notifications (
    id SERIAL PRIMARY KEY,
    recipient VARCHAR(190) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body_html TEXT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    error_message TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    sent_at TIMESTAMP NULL
);
CREATE INDEX IF NOT EXISTS idx_email_notifications_status ON email_notifications(status);
