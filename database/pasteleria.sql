-- ============================================================
--  pasteleria.sql — Schema completo para Pastelería Laravel
--  Generado a partir de todas las migraciones del proyecto
--  Base de datos: pasteleriabur
-- ============================================================

CREATE DATABASE IF NOT EXISTS `pasteleriabur`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `pasteleriabur`;

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
--  Tabla de migraciones de Laravel
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migrations` (
    `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch`     INT          NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  1. users
-- ------------------------------------------------------------
CREATE TABLE `users` (
    `id`                            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre`                        VARCHAR(255)    NOT NULL,
    `email`                         VARCHAR(255)    NOT NULL,
    `avatar`                        VARCHAR(255)    DEFAULT NULL,
    `password`                      VARCHAR(255)    NOT NULL,
    `rol`                           ENUM('root','admin','usuario') NOT NULL DEFAULT 'usuario',
    `activo`                        TINYINT(1)      NOT NULL DEFAULT 1,
    -- Permisos
    `permiso_ingredientes`          TINYINT(1)      NOT NULL DEFAULT 1,
    `permiso_recetas`               TINYINT(1)      NOT NULL DEFAULT 1,
    `permiso_presupuestos`          TINYINT(1)      NOT NULL DEFAULT 1,
    `permiso_ventas`                TINYINT(1)      NOT NULL DEFAULT 1,
    `permiso_reportes`              TINYINT(1)      NOT NULL DEFAULT 1,
    -- Datos de empresa
    `empresa_nombre`                VARCHAR(255)    DEFAULT NULL,
    `empresa_logo`                  VARCHAR(255)    DEFAULT NULL,
    `empresa_direccion`             VARCHAR(255)    DEFAULT NULL,
    `empresa_telefono`              VARCHAR(255)    DEFAULT NULL,
    -- Costos operativos (agregados por migraciones posteriores)
    `costo_hora_cocina`             DECIMAL(12,2)   DEFAULT 0.00,
    `productos_mensuales_estimados` INT             NOT NULL DEFAULT 50,
    `costo_hora_trabajo`            DECIMAL(10,2)   NOT NULL DEFAULT 10.00,
    -- Sesión
    `ultimo_acceso`                 TIMESTAMP       NULL DEFAULT NULL,
    `email_verified_at`             TIMESTAMP       NULL DEFAULT NULL,
    `remember_token`                VARCHAR(100)    DEFAULT NULL,
    `created_at`                    TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`                    TIMESTAMP       NULL DEFAULT NULL,
    `deleted_at`                    TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  2. clientes  (debe ir antes de presupuestos y ventas)
-- ------------------------------------------------------------
CREATE TABLE `clientes` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`        BIGINT UNSIGNED NOT NULL,
    `nombre`         VARCHAR(255)    NOT NULL,
    `telefono`       VARCHAR(255)    DEFAULT NULL,
    `email`          VARCHAR(255)    DEFAULT NULL,
    `direccion`      TEXT            DEFAULT NULL,
    `notas`          TEXT            DEFAULT NULL,
    -- Estadísticas
    `total_pedidos`  INT             NOT NULL DEFAULT 0,
    `total_compras`  DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `primera_compra` DATE            DEFAULT NULL,
    `ultima_compra`  DATE            DEFAULT NULL,
    `activo`         TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`     TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `clientes_email_index`          (`email`),
    KEY `clientes_user_id_nombre_index` (`user_id`, `nombre`),
    KEY `clientes_user_id_tel_index`    (`user_id`, `telefono`),
    CONSTRAINT `clientes_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  3. ingredientes
-- ------------------------------------------------------------
CREATE TABLE `ingredientes` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`           BIGINT UNSIGNED NOT NULL,
    `nombre`            VARCHAR(255)    NOT NULL,
    `costo_base`        DECIMAL(10,2)   NOT NULL,
    `unidad_base`       VARCHAR(255)    NOT NULL,
    `categoria`         VARCHAR(255)    DEFAULT NULL,
    `descripcion`       TEXT            DEFAULT NULL,
    `stock`             DECIMAL(10,2)   DEFAULT NULL,
    `activo`            TINYINT(1)      NOT NULL DEFAULT 1,
    `fecha_eliminacion` TIMESTAMP       NULL DEFAULT NULL,
    `created_at`        TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`        TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `ingredientes_user_id_activo_index` (`user_id`, `activo`),
    CONSTRAINT `ingredientes_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  4. factor_conversiones
-- ------------------------------------------------------------
CREATE TABLE `factor_conversiones` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ingrediente_id` BIGINT UNSIGNED NOT NULL,
    `unidad_destino` VARCHAR(255)    NOT NULL,
    `factor`         DECIMAL(10,6)   NOT NULL,
    `created_at`     TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `factor_conversiones_ingrediente_unidad_unique` (`ingrediente_id`, `unidad_destino`),
    CONSTRAINT `factor_conversiones_ingrediente_id_foreign`
        FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  5. recetas
-- ------------------------------------------------------------
CREATE TABLE `recetas` (
    `id`                  BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `user_id`             BIGINT UNSIGNED  NOT NULL,
    `nombre`              VARCHAR(255)     NOT NULL,
    `descripcion`         TEXT             DEFAULT NULL,
    `imagen`              VARCHAR(255)     DEFAULT NULL,
    `tiempo_preparacion`  INT              DEFAULT NULL,
    `tiempo_total`        INT              DEFAULT NULL,
    -- Rendimiento
    `rendimiento_cantidad` DECIMAL(10,2)   NOT NULL DEFAULT 1.00,
    `rendimiento_unidad`   VARCHAR(255)    NOT NULL DEFAULT 'unidad',
    -- Costos adicionales (precisión aumentada en migración 2026_01_19)
    `costo_mano_obra`     DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
    `costo_servicios`     DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
    `costo_otros`         DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
    -- Totales
    `costo_total`         DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
    `precio_venta`        DECIMAL(15,2)    NOT NULL DEFAULT 0.00,
    `margen_ganancia`     DECIMAL(8,4)     NOT NULL DEFAULT 0.0000,
    `margen_objetivo`     INT              NOT NULL DEFAULT 30,
    `etiquetas`           JSON             DEFAULT NULL,
    `activo`              TINYINT(1)       NOT NULL DEFAULT 1,
    `fecha_eliminacion`   TIMESTAMP        NULL DEFAULT NULL,
    `created_at`          TIMESTAMP        NULL DEFAULT NULL,
    `updated_at`          TIMESTAMP        NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `recetas_user_id_activo_index` (`user_id`, `activo`),
    CONSTRAINT `recetas_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  6. receta_ingrediente
-- ------------------------------------------------------------
CREATE TABLE `receta_ingrediente` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `receta_id`      BIGINT UNSIGNED NOT NULL,
    `ingrediente_id` BIGINT UNSIGNED NOT NULL,
    `cantidad`       DECIMAL(10,4)   NOT NULL,
    `unidad`         VARCHAR(255)    NOT NULL,
    `costo`          DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `created_at`     TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `receta_ingrediente_receta_id_ingrediente_id_index` (`receta_id`, `ingrediente_id`),
    CONSTRAINT `receta_ingrediente_receta_id_foreign`
        FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `receta_ingrediente_ingrediente_id_foreign`
        FOREIGN KEY (`ingrediente_id`) REFERENCES `ingredientes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  7. receta_pasos
-- ------------------------------------------------------------
CREATE TABLE `receta_pasos` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `receta_id`       BIGINT UNSIGNED NOT NULL,
    `numero`          INT             NOT NULL,
    `descripcion`     TEXT            NOT NULL,
    `tiempo_estimado` INT             DEFAULT NULL,
    `created_at`      TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `receta_pasos_receta_id_index` (`receta_id`),
    CONSTRAINT `receta_pasos_receta_id_foreign`
        FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  8. materiales
-- ------------------------------------------------------------
CREATE TABLE `materiales` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     BIGINT UNSIGNED NOT NULL,
    `nombre`      VARCHAR(255)    NOT NULL,
    `descripcion` TEXT            DEFAULT NULL,
    `costo`       DECIMAL(15,2)   NOT NULL,
    `unidad`      VARCHAR(255)    NOT NULL DEFAULT 'unidad',
    `categoria`   VARCHAR(255)    DEFAULT NULL,
    `stock`       INT             NOT NULL DEFAULT 0,
    `activo`      TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `materiales_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  9. material_receta
-- ------------------------------------------------------------
CREATE TABLE `material_receta` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `receta_id`     BIGINT UNSIGNED NOT NULL,
    `material_id`   BIGINT UNSIGNED NOT NULL,
    `cantidad`      DECIMAL(10,2)   NOT NULL DEFAULT 1.00,
    `costo_unitario` DECIMAL(15,2)  NOT NULL,
    `created_at`    TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`    TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `material_receta_receta_id_foreign`
        FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `material_receta_material_id_foreign`
        FOREIGN KEY (`material_id`) REFERENCES `materiales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  10. presupuestos
-- ------------------------------------------------------------
CREATE TABLE `presupuestos` (
    `id`                     BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `user_id`                BIGINT UNSIGNED  NOT NULL,
    `numero`                 INT UNSIGNED     DEFAULT NULL,
    `numero_pedido_cliente`  INT UNSIGNED     DEFAULT NULL,
    `cliente_id`             BIGINT UNSIGNED  DEFAULT NULL,
    -- Datos del cliente (desnormalizados para historial)
    `cliente_nombre`         VARCHAR(255)     NOT NULL,
    `cliente_telefono`       VARCHAR(255)     DEFAULT NULL,
    `cliente_email`          VARCHAR(255)     DEFAULT NULL,
    `cliente_direccion`      TEXT             DEFAULT NULL,
    -- Fechas
    `fecha_evento`           DATE             DEFAULT NULL,
    `fecha_entrega`          DATE             NOT NULL,
    -- Estado
    `estado`                 ENUM('pendiente','aprobado','rechazado','completado','cancelado')
                             NOT NULL DEFAULT 'pendiente',
    -- Totales
    `subtotal`               DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
    `impuesto`               DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
    `descuento`              DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
    `total`                  DECIMAL(10,2)    NOT NULL DEFAULT 0.00,
    `notas`                  TEXT             DEFAULT NULL,
    `activo`                 TINYINT(1)       NOT NULL DEFAULT 1,
    `fecha_eliminacion`      TIMESTAMP        NULL DEFAULT NULL,
    `created_at`             TIMESTAMP        NULL DEFAULT NULL,
    `updated_at`             TIMESTAMP        NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `presupuestos_user_id_estado_activo_index` (`user_id`, `estado`, `activo`),
    KEY `presupuestos_user_id_numero_index`        (`user_id`, `numero`),
    KEY `presupuestos_cliente_id_num_pedido_index` (`cliente_id`, `numero_pedido_cliente`),
    CONSTRAINT `presupuestos_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `presupuestos_cliente_id_foreign`
        FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  11. presupuesto_items
-- ------------------------------------------------------------
CREATE TABLE `presupuesto_items` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `presupuesto_id`  BIGINT UNSIGNED NOT NULL,
    `receta_id`       BIGINT UNSIGNED DEFAULT NULL,
    `nombre`          VARCHAR(255)    NOT NULL,
    `descripcion`     TEXT            DEFAULT NULL,
    `cantidad`        INT             NOT NULL DEFAULT 1,
    `precio_unitario` DECIMAL(10,2)   NOT NULL,
    `subtotal`        DECIMAL(10,2)   NOT NULL,
    `created_at`      TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `presupuesto_items_presupuesto_id_index` (`presupuesto_id`),
    CONSTRAINT `presupuesto_items_presupuesto_id_foreign`
        FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE CASCADE,
    CONSTRAINT `presupuesto_items_receta_id_foreign`
        FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  12. ventas
-- ------------------------------------------------------------
CREATE TABLE `ventas` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`           BIGINT UNSIGNED NOT NULL,
    `presupuesto_id`    BIGINT UNSIGNED DEFAULT NULL,
    `cliente_id`        BIGINT UNSIGNED DEFAULT NULL,
    -- Datos del cliente (desnormalizados)
    `cliente_nombre`    VARCHAR(255)    NOT NULL,
    `cliente_telefono`  VARCHAR(255)    DEFAULT NULL,
    `cliente_email`     VARCHAR(255)    DEFAULT NULL,
    `cliente_direccion` TEXT            DEFAULT NULL,
    -- Fechas
    `fecha_venta`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_entrega`     DATE            NOT NULL,
    -- Estado y pago
    `estado`            ENUM('pendiente','completada','cancelada') NOT NULL DEFAULT 'pendiente',
    `metodo_pago`       VARCHAR(255)    DEFAULT NULL,
    -- Totales
    `subtotal`          DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `impuesto`          DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `descuento`         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `total`             DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `notas`             TEXT            DEFAULT NULL,
    `activo`            TINYINT(1)      NOT NULL DEFAULT 1,
    `fecha_eliminacion` TIMESTAMP       NULL DEFAULT NULL,
    `created_at`        TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`        TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `ventas_user_id_estado_activo_index` (`user_id`, `estado`, `activo`),
    CONSTRAINT `ventas_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `ventas_presupuesto_id_foreign`
        FOREIGN KEY (`presupuesto_id`) REFERENCES `presupuestos` (`id`) ON DELETE SET NULL,
    CONSTRAINT `ventas_cliente_id_foreign`
        FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  13. venta_items
-- ------------------------------------------------------------
CREATE TABLE `venta_items` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `venta_id`        BIGINT UNSIGNED NOT NULL,
    `receta_id`       BIGINT UNSIGNED DEFAULT NULL,
    `nombre`          VARCHAR(255)    NOT NULL,
    `descripcion`     TEXT            DEFAULT NULL,
    `cantidad`        INT             NOT NULL DEFAULT 1,
    `precio_unitario` DECIMAL(10,2)   NOT NULL,
    `subtotal`        DECIMAL(10,2)   NOT NULL,
    `created_at`      TIMESTAMP       NULL DEFAULT NULL,
    `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `venta_items_venta_id_index` (`venta_id`),
    CONSTRAINT `venta_items_venta_id_foreign`
        FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
    CONSTRAINT `venta_items_receta_id_foreign`
        FOREIGN KEY (`receta_id`) REFERENCES `recetas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  14. cloudinary_images
-- ------------------------------------------------------------
CREATE TABLE `cloudinary_images` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    BIGINT UNSIGNED NOT NULL,
    `public_id`  VARCHAR(255)    NOT NULL,
    `image_url`  VARCHAR(255)    NOT NULL,
    `modelo`     VARCHAR(255)    DEFAULT NULL,
    `model_id`   BIGINT UNSIGNED DEFAULT NULL,
    `created_at` TIMESTAMP       NULL DEFAULT NULL,
    `updated_at` TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `cloudinary_images_user_id_modelo_index` (`user_id`, `modelo`),
    CONSTRAINT `cloudinary_images_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
--  15. gastos_fijos
-- ------------------------------------------------------------
CREATE TABLE `gastos_fijos` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    BIGINT UNSIGNED NOT NULL,
    `nombre`     VARCHAR(255)    NOT NULL,
    `tipo`       VARCHAR(255)    NOT NULL DEFAULT 'servicio',
    `monto`      DECIMAL(10,2)   NOT NULL,
    `mes`        INT             NOT NULL,
    `anio`       INT             NOT NULL,
    `notas`      TEXT            DEFAULT NULL,
    `activo`     TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP       NULL DEFAULT NULL,
    `updated_at` TIMESTAMP       NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `gastos_fijos_user_nombre_mes_anio_unique` (`user_id`, `nombre`, `mes`, `anio`),
    CONSTRAINT `gastos_fijos_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  FIN DEL SCRIPT
-- ============================================================
