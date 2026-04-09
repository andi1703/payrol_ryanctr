-- Fix QR Codes for imported employees
-- Update QR codes to use NIP instead of timestamp
-- Format: QR-{nip} instead of QR-{timestamp}-{random}

UPDATE tb_karyawan
SET qr_code = CONCAT('QR-', nip)
WHERE nip IS NOT NULL 
  AND nip != '' 
  AND (qr_code NOT LIKE CONCAT('QR-', nip) OR qr_code LIKE 'QR-%-%');

-- Display updated records
SELECT id, nama, nip, qr_code 
FROM tb_karyawan 
WHERE nip IS NOT NULL
ORDER BY id DESC
LIMIT 20;
