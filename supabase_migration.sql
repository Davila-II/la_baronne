-- Migration Supabase (PostgreSQL) pour DjoKhouse
-- À exécuter une fois dans Supabase > SQL Editor (idempotent)

-- 1. Nouvelles colonnes sur site_settings
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS instagram TEXT;
ALTER TABLE site_settings ADD COLUMN IF NOT EXISTS rccm TEXT;

-- 2. Nouvelles colonnes sur properties (fiche détaillée des biens)
ALTER TABLE properties ADD COLUMN IF NOT EXISTS reference TEXT;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS negotiation_terms TEXT;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS land_info TEXT;
ALTER TABLE properties ADD COLUMN IF NOT EXISTS manager_contact TEXT;

-- 3. Mise à jour des liens réseaux sociaux officiels et numéro WhatsApp
UPDATE site_settings
SET
    facebook  = 'https://www.facebook.com/profile.php?id=61596934201821&mibextid=rS40aB7S9Ucbxw6v',
    instagram = 'https://www.instagram.com/djokhousesarl?cnvx=MW5sOHAzMmZpY2k0eQ==',
    linkedin  = 'https://www.linkedin.com/in/djokhouse-sarl-059209452?utm_source=share_via&utm_content=profile&utm_medium=member_android',
    whatsapp  = '+237 6 89 18 94 84',
    phone2    = '+237 6 89 18 94 84'
WHERE id = 1;
