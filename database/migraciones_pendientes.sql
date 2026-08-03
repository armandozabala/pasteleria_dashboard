-- ============================================================
--  migraciones_pendientes.sql
--  Equivalente SQL de las migraciones 2026-07-23
--  Ejecutar en phpMyAdmin ANTES de importar produccion_data.sql
--  Usa IF NOT EXISTS — seguro correrlo aunque ya estén las columnas
-- ============================================================

-- 1. add_cantidad_presentacion_to_ingredientes
ALTER TABLE `ingredientes`
    ADD COLUMN IF NOT EXISTS `cantidad_presentacion` DECIMAL(10,4) NULL AFTER `costo_base`;

-- 2. add_cantidad_presentacion_to_materiales
ALTER TABLE `materiales`
    ADD COLUMN IF NOT EXISTS `cantidad_presentacion` DECIMAL(10,4) NULL AFTER `costo`;

-- 3. add_marca_lugar_compra_to_ingredientes
ALTER TABLE `ingredientes`
    ADD COLUMN IF NOT EXISTS `marca` VARCHAR(255) NULL AFTER `nombre`,
    ADD COLUMN IF NOT EXISTS `lugar_compra` VARCHAR(255) NULL AFTER `marca`;

-- 4. add_precio_compra_to_ingredientes
ALTER TABLE `ingredientes`
    ADD COLUMN IF NOT EXISTS `precio_compra` DECIMAL(12,2) NULL AFTER `costo_base`;

-- 5. add_precio_compra_to_materiales
ALTER TABLE `materiales`
    ADD COLUMN IF NOT EXISTS `precio_compra` DECIMAL(12,2) NULL AFTER `costo`;

-- 6. add_lugar_compra_to_materiales
ALTER TABLE `materiales`
    ADD COLUMN IF NOT EXISTS `lugar_compra` VARCHAR(255) NULL AFTER `nombre`;

-- Registrar las migraciones en la tabla de Laravel
INSERT IGNORE INTO `migrations` (`migration`, `batch`)
SELECT migration, (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations m2) FROM (
    SELECT '2026_07_23_021557_add_cantidad_presentacion_to_ingredientes' AS migration UNION ALL
    SELECT '2026_07_23_021559_add_cantidad_presentacion_to_materiales' UNION ALL
    SELECT '2026_07_23_030421_add_marca_lugar_compra_to_ingredientes' UNION ALL
    SELECT '2026_07_23_032244_add_precio_compra_to_recursos' UNION ALL
    SELECT '2026_07_23_032246_add_precio_compra_to_materiales' UNION ALL
    SELECT '2026_07_23_034135_add_lugar_compra_to_materiales'
) AS pending;
