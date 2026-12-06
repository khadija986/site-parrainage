-- À appliquer après site_de_parrainage.sql. Peut être réexécuté.
CREATE TABLE IF NOT EXISTS revelation (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  telephone_filleul VARCHAR(20) NOT NULL UNIQUE,
  revelee TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_revelation_association FOREIGN KEY (telephone_filleul)
    REFERENCES association (telephone_filleul) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS ceremonie (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  version BIGINT UNSIGNED NOT NULL DEFAULT 0,
  replay BIGINT UNSIGNED NOT NULL DEFAULT 0,
  revelation_id BIGINT UNSIGNED NULL,
  phase ENUM('attente','filleul','association','fin') NOT NULL DEFAULT 'attente',
  pause TINYINT(1) NOT NULL DEFAULT 0,
  projection_hash CHAR(64) NULL,
  CONSTRAINT fk_ceremonie_revelation FOREIGN KEY (revelation_id)
    REFERENCES revelation (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO ceremonie (id) VALUES (1);

-- Les associations créées par les versions précédentes sont déjà publiées.
INSERT INTO revelation (telephone_filleul, revelee)
SELECT a.telephone_filleul, 1
FROM association a LEFT JOIN revelation r ON r.telephone_filleul = a.telephone_filleul
WHERE r.id IS NULL
ORDER BY a.date_tirage, a.telephone_filleul;
