-- ====================================
-- Base de datos: divisas
-- Conversor Sol Peruano ↔ Peso Chileno
-- ====================================

CREATE DATABASE IF NOT EXISTS divisas
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE divisas;

-- Tabla de tasas de cambio
CREATE TABLE IF NOT EXISTS tasas_cambio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    valor_sol DECIMAL(10,4) NOT NULL COMMENT 'Cuántos CLP por 1 SOL',
    fecha_registro DATETIME NOT NULL,
    device_id VARCHAR(255) DEFAULT NULL COMMENT 'ID del dispositivo que registró la tasa',
    INDEX idx_fecha (fecha_registro),
    INDEX idx_device (device_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de conversiones guardadas
CREATE TABLE IF NOT EXISTS conversiones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    monto_soles DECIMAL(10,2) NOT NULL COMMENT 'Monto en soles peruanos',
    monto_pesos DECIMAL(10,2) NOT NULL COMMENT 'Equivalente en pesos chilenos',
    tasa_usada DECIMAL(10,4) NOT NULL COMMENT 'Tasa al momento de la conversión',
    nota VARCHAR(500) DEFAULT NULL COMMENT 'Nota/mensaje del usuario',
    fecha DATETIME NOT NULL COMMENT 'Fecha y hora de la conversión',
    device_id VARCHAR(255) DEFAULT NULL COMMENT 'ID del dispositivo origen',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_fecha (fecha),
    INDEX idx_device (device_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
