-- Fix dokumen_sk to allow NULL values
ALTER TABLE `pengurus` MODIFY COLUMN `dokumen_sk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;

-- Update existing empty dokumen_sk values to NULL
UPDATE `pengurus` SET `dokumen_sk` = NULL WHERE `dokumen_sk` = '';

-- Add indexes for better performance
ALTER TABLE `pengurus` ADD INDEX `idx_id_anggota` (`id_anggota`);
ALTER TABLE `pengurus` ADD INDEX `idx_status_jabatan` (`status_jabatan`);
ALTER TABLE `pengurus` ADD INDEX `idx_periode` (`periode`);

-- Ensure foreign key constraints are properly set
ALTER TABLE `pengurus` DROP FOREIGN KEY `pengurus_ibfk_1`;
ALTER TABLE `pengurus` ADD CONSTRAINT `pengurus_ibfk_1` 
    FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) 
    ON DELETE RESTRICT ON UPDATE CASCADE;
