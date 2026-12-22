-- 002_content.sql
CREATE TABLE IF NOT EXISTS categories (
    id SERIAL PRIMARY KEY,
    slug VARCHAR(120) NOT NULL UNIQUE,
    type VARCHAR(30) NOT NULL DEFAULT 'service', -- service | project
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS category_translations (
    id SERIAL PRIMARY KEY,
    category_id INT NOT NULL REFERENCES categories(id) ON DELETE CASCADE,
    locale VARCHAR(5) NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    UNIQUE(category_id, locale)
);

CREATE TABLE IF NOT EXISTS services (
    id SERIAL PRIMARY KEY,
    category_id INT NULL REFERENCES categories(id) ON DELETE SET NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    icon VARCHAR(80) NULL,
    image_path VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_published BOOLEAN NOT NULL DEFAULT TRUE,
    is_featured BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_services_published ON services(is_published);

CREATE TABLE IF NOT EXISTS service_translations (
    id SERIAL PRIMARY KEY,
    service_id INT NOT NULL REFERENCES services(id) ON DELETE CASCADE,
    locale VARCHAR(5) NOT NULL,
    title VARCHAR(180) NOT NULL,
    excerpt TEXT NULL,
    body TEXT NULL,
    scope TEXT NULL,
    benefits TEXT NULL,
    seo_title VARCHAR(180) NULL,
    seo_description VARCHAR(255) NULL,
    UNIQUE(service_id, locale)
);

CREATE TABLE IF NOT EXISTS projects (
    id SERIAL PRIMARY KEY,
    category_id INT NULL REFERENCES categories(id) ON DELETE SET NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    location VARCHAR(150) NULL,
    project_type VARCHAR(100) NULL,
    surface_m2 NUMERIC(10,2) NULL,
    completed_at DATE NULL,
    is_published BOOLEAN NOT NULL DEFAULT TRUE,
    is_featured BOOLEAN NOT NULL DEFAULT FALSE,
    is_demo BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_projects_published ON projects(is_published);

CREATE TABLE IF NOT EXISTS project_translations (
    id SERIAL PRIMARY KEY,
    project_id INT NOT NULL REFERENCES projects(id) ON DELETE CASCADE,
    locale VARCHAR(5) NOT NULL,
    title VARCHAR(180) NOT NULL,
    excerpt TEXT NULL,
    body TEXT NULL,
    seo_title VARCHAR(180) NULL,
    seo_description VARCHAR(255) NULL,
    UNIQUE(project_id, locale)
);

CREATE TABLE IF NOT EXISTS project_images (
    id SERIAL PRIMARY KEY,
    project_id INT NOT NULL REFERENCES projects(id) ON DELETE CASCADE,
    path VARCHAR(255) NOT NULL,
    kind VARCHAR(20) NOT NULL DEFAULT 'gallery', -- gallery|before|after|cover
    sort_order INT NOT NULL DEFAULT 0,
    caption VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);
CREATE INDEX IF NOT EXISTS idx_project_images_project ON project_images(project_id, sort_order);

CREATE TABLE IF NOT EXISTS faqs (
    id SERIAL PRIMARY KEY,
    sort_order INT NOT NULL DEFAULT 0,
    is_published BOOLEAN NOT NULL DEFAULT TRUE,
    page VARCHAR(60) NOT NULL DEFAULT 'faq',
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS faq_translations (
    id SERIAL PRIMARY KEY,
    faq_id INT NOT NULL REFERENCES faqs(id) ON DELETE CASCADE,
    locale VARCHAR(5) NOT NULL,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    UNIQUE(faq_id, locale)
);

CREATE TABLE IF NOT EXISTS testimonials (
    id SERIAL PRIMARY KEY,
    author_name VARCHAR(120) NULL,
    author_role VARCHAR(120) NULL,
    is_published BOOLEAN NOT NULL DEFAULT FALSE,
    is_sample BOOLEAN NOT NULL DEFAULT TRUE,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS testimonial_translations (
    id SERIAL PRIMARY KEY,
    testimonial_id INT NOT NULL REFERENCES testimonials(id) ON DELETE CASCADE,
    locale VARCHAR(5) NOT NULL,
    body TEXT NOT NULL,
    UNIQUE(testimonial_id, locale)
);
