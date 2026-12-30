-- Testitietokannan taulut (samat rakenteet kuin manalasdungeon.lv:n tuotantokannassa: blogi ja vieraskirja).
DROP TABLE IF EXISTS zinas, viesu_gramata, vestules;

CREATE TABLE zinas (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    virsraksts VARCHAR(160) NOT NULL,
    teksts     TEXT         NOT NULL,
    kategorija VARCHAR(20)  NOT NULL DEFAULT 'zina',
    izveidots  DATETIME     NOT NULL,
    publicets  TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    INDEX idx_izveidots (izveidots),
    INDEX idx_kategorija (kategorija)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE viesu_gramata (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nosaukums    VARCHAR(60)  NOT NULL,
    zina         TEXT         NOT NULL,
    saite        VARCHAR(255) NULL,
    tips         VARCHAR(20)  NULL,
    izveidots    DATETIME     NOT NULL,
    ip_hash      CHAR(64)     NOT NULL DEFAULT '',
    apstiprinats TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    INDEX idx_izveidots (izveidots)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Raksti man -postikortit (sama määrittely kuin includes/vestules.php VESTULES_DDL)
CREATE TABLE vestules (
    id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vards     VARCHAR(60)  NOT NULL DEFAULT '',
    epasts    VARCHAR(120) NOT NULL DEFAULT '',
    temats    VARCHAR(12)  NOT NULL DEFAULT 'cits',
    teksts    TEXT         NOT NULL,
    lapa      VARCHAR(40)  NOT NULL DEFAULT '',
    vieta     VARCHAR(60)  NOT NULL DEFAULT '',
    lat       DECIMAL(7,4) NULL,
    lon       DECIMAL(7,4) NULL,
    atbilde   TINYINT(1)   NOT NULL DEFAULT 0,
    valoda    CHAR(2)      NOT NULL DEFAULT 'lv',
    izveidots DATETIME     NOT NULL,
    ip_hash   CHAR(64)     NOT NULL DEFAULT '',
    statuss   VARCHAR(10)  NOT NULL DEFAULT 'jauns',
    pasts     TINYINT(1)   NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    INDEX idx_izveidots (izveidots),
    INDEX idx_statuss (statuss)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
