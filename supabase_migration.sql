-- Migration Supabase (PostgreSQL) pour DjoKhouse SARL
-- À copier-coller et exécuter dans Supabase > SQL Editor (idempotent)

-- 1. Nouvelles colonnes sur site_settings
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS instagram TEXT;
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS rccm TEXT;

-- 2. Nouvelles colonnes sur properties (fiche détaillée des biens)
ALTER TABLE properties ADD COLUMN IF NOT EXISTS reference TEXT;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS negotiation_terms TEXT;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS land_info TEXT;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS manager_contact TEXT;

-- 3. Uniformisation en DjoKhouse SARL + liens réseaux sociaux officiels et WhatsApp
UPDATE site_settings
SET
    site_name     = 'DjoKhouse SARL',
    about_summary = REPLACE(about_summary, 'SCI', 'SARL'),
    phone         = '+237 6 87 01 75 33',
    phone2        = '+237 6 89 18 94 84',
    whatsapp      = '+237 6 89 18 94 84',
    email         = 'djokhousesarl@gmail.com',
    facebook      = 'https://www.facebook.com/profile.php?id=61596934201821&mibextid=rS40aB7S9Ucbxw6v',
    instagram     = 'https://www.instagram.com/djokhousesarl?cnvx=MW5sOHAzMmZpY2k0eQ==',
    linkedin      = 'https://www.linkedin.com/in/djokhouse-sarl-059209452?utm_source=share_via&utm_content=profile&utm_medium=member_android'
WHERE id = 1;

-- 4. Uniformisation des témoignages (SCI -> SARL)
UPDATE testimonials
SET content = REPLACE(content, 'SCI', 'SARL')
WHERE content LIKE '%SCI%';

-- 5. Table Documentation (fichiers PDF classés par catégories)
CREATE TABLE IF NOT EXISTS documents (
    id BIGSERIAL PRIMARY KEY,
    title TEXT NOT NULL,
    category TEXT NOT NULL,
    description TEXT,
    file_url TEXT NOT NULL,
    file_size TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW()
);
