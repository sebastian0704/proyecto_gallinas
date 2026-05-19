CREATE DATABASE IF NOT EXISTS gallinas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gallinas;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS tipo_conteo_huevo;
DROP TABLE IF EXISTS conteo_huevo;
DROP TABLE IF EXISTS alimento;
DROP TABLE IF EXISTS detalles_gasto;
DROP TABLE IF EXISTS gastos;
DROP TABLE IF EXISTS ventas;
DROP TABLE IF EXISTS lote_usuario;
DROP TABLE IF EXISTS lote;
DROP TABLE IF EXISTS usuario;
DROP TABLE IF EXISTS categoria_gasto;
DROP TABLE IF EXISTS tipo_huevo;
DROP TABLE IF EXISTS tipo_usuario;
DROP TABLE IF EXISTS estado;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE estado (
  id_estado INT NOT NULL AUTO_INCREMENT,
  descripcion VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_estado),
  UNIQUE KEY uk_estado_descripcion (descripcion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tipo_usuario (
  id_tipo_usuario INT NOT NULL AUTO_INCREMENT,
  descripcion VARCHAR(100) NOT NULL,
  nivel_acceso INT NOT NULL DEFAULT 1,
  PRIMARY KEY (id_tipo_usuario),
  UNIQUE KEY uk_tipo_usuario_descripcion (descripcion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuario (
  id_usuario INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telefono VARCHAR(20) NULL,
  empresa VARCHAR(100) NULL,
  direccion VARCHAR(255) NULL,
  ciudad VARCHAR(100) NULL,
  password_hash VARCHAR(255) NULL,
  fecha_creo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_ultimo_login DATETIME NULL,
  id_estado INT NOT NULL DEFAULT 1,
  id_tipo_usuario INT NOT NULL DEFAULT 2,
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uk_usuario_email (email),
  KEY idx_usuario_estado (id_estado),
  KEY idx_usuario_tipo (id_tipo_usuario),
  CONSTRAINT fk_usuario_estado
    FOREIGN KEY (id_estado) REFERENCES estado (id_estado)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_usuario_tipo_usuario
    FOREIGN KEY (id_tipo_usuario) REFERENCES tipo_usuario (id_tipo_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lote (
  id_lote INT NOT NULL AUTO_INCREMENT,
  id_estado INT NOT NULL DEFAULT 1,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NULL,
  cantidad INT NOT NULL,
  fecha_creo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_lote),
  KEY idx_lote_estado (id_estado),
  CONSTRAINT fk_lote_estado
    FOREIGN KEY (id_estado) REFERENCES estado (id_estado)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lote_usuario (
  id_lote_usuario INT NOT NULL AUTO_INCREMENT,
  id_lote INT NOT NULL,
  id_usuario INT NOT NULL,
  PRIMARY KEY (id_lote_usuario),
  UNIQUE KEY uk_lote_usuario (id_lote, id_usuario),
  KEY idx_lote_usuario_usuario (id_usuario),
  CONSTRAINT fk_lote_usuario_lote
    FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_lote_usuario_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tipo_huevo (
  id_tipo_huevo INT NOT NULL AUTO_INCREMENT,
  descripcion VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_tipo_huevo),
  UNIQUE KEY uk_tipo_huevo_descripcion (descripcion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE conteo_huevo (
  id_conteo_huevo INT NOT NULL AUTO_INCREMENT,
  id_lote INT NOT NULL,
  fecha_conteo DATE NOT NULL,
  cantidad_danados INT NOT NULL DEFAULT 0,
  cantidad_buenos INT NOT NULL DEFAULT 0,
  fecha_creo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_conteo_huevo),
  KEY idx_conteo_lote (id_lote),
  KEY idx_conteo_fecha (fecha_conteo),
  CONSTRAINT fk_conteo_huevo_lote
    FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tipo_conteo_huevo (
  id_tipo_conteo_huevo INT NOT NULL AUTO_INCREMENT,
  id_tipo_huevo INT NOT NULL,
  id_conteo_huevo INT NOT NULL,
  cantidad INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id_tipo_conteo_huevo),
  UNIQUE KEY uk_tipo_conteo (id_tipo_huevo, id_conteo_huevo),
  KEY idx_tipo_conteo_conteo (id_conteo_huevo),
  CONSTRAINT fk_tipo_conteo_tipo_huevo
    FOREIGN KEY (id_tipo_huevo) REFERENCES tipo_huevo (id_tipo_huevo)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_tipo_conteo_conteo
    FOREIGN KEY (id_conteo_huevo) REFERENCES conteo_huevo (id_conteo_huevo)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE alimento (
  id_alimento INT NOT NULL AUTO_INCREMENT,
  id_lote INT NOT NULL,
  id_estado INT NOT NULL DEFAULT 1,
  kilos DECIMAL(10,2) NOT NULL,
  costo_total DECIMAL(12,2) NULL,
  fecha_inicio DATE NOT NULL,
  fecha_fin DATE NULL,
  codigo_alimento VARCHAR(100) NOT NULL,
  observaciones TEXT NULL,
  fecha_creo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_alimento),
  KEY idx_alimento_lote (id_lote),
  KEY idx_alimento_estado (id_estado),
  CONSTRAINT fk_alimento_lote
    FOREIGN KEY (id_lote) REFERENCES lote (id_lote)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_alimento_estado
    FOREIGN KEY (id_estado) REFERENCES estado (id_estado)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ventas (
  id_venta INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL DEFAULT 1,
  fecha_venta DATE NOT NULL,
  cliente VARCHAR(150) NOT NULL,
  cantidad_panales INT NOT NULL,
  precio_panal DECIMAL(12,2) NOT NULL,
  total_venta DECIMAL(12,2) NOT NULL,
  observaciones TEXT NULL,
  fecha_creo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_venta),
  KEY idx_ventas_usuario (id_usuario),
  KEY idx_ventas_fecha (fecha_venta),
  CONSTRAINT fk_ventas_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categoria_gasto (
  id_categoria INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  PRIMARY KEY (id_categoria),
  UNIQUE KEY uk_categoria_gasto_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE gastos (
  id_gasto INT NOT NULL AUTO_INCREMENT,
  id_usuario INT NOT NULL DEFAULT 1,
  id_categoria INT NOT NULL,
  fecha_gasto DATE NOT NULL,
  descripcion VARCHAR(255) NOT NULL,
  monto DECIMAL(12,2) NOT NULL,
  observaciones TEXT NULL,
  fecha_creo DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_gasto),
  KEY idx_gastos_usuario (id_usuario),
  KEY idx_gastos_categoria (id_categoria),
  KEY idx_gastos_fecha (fecha_gasto),
  CONSTRAINT fk_gastos_usuario
    FOREIGN KEY (id_usuario) REFERENCES usuario (id_usuario)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_gastos_categoria
    FOREIGN KEY (id_categoria) REFERENCES categoria_gasto (id_categoria)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detalles_gasto (
  id_detalles_gasto INT NOT NULL AUTO_INCREMENT,
  id_gasto INT NOT NULL,
  id_estado INT NOT NULL DEFAULT 1,
  descripcion TEXT NOT NULL,
  PRIMARY KEY (id_detalles_gasto),
  KEY idx_detalles_gasto_gasto (id_gasto),
  KEY idx_detalles_gasto_estado (id_estado),
  CONSTRAINT fk_detalles_gasto_gasto
    FOREIGN KEY (id_gasto) REFERENCES gastos (id_gasto)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_detalles_gasto_estado
    FOREIGN KEY (id_estado) REFERENCES estado (id_estado)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO estado (id_estado, descripcion) VALUES
  (1, 'ACTIVO'),
  (2, 'INACTIVO'),
  (3, 'FINALIZADO');

INSERT INTO tipo_usuario (id_tipo_usuario, descripcion, nivel_acceso) VALUES
  (1, 'ADMINISTRADOR', 3),
  (2, 'TRABAJADOR', 1);

INSERT INTO tipo_huevo (id_tipo_huevo, descripcion) VALUES
  (1, 'EXTRA_GRANDE'),
  (2, 'GRANDE'),
  (3, 'MEDIANO'),
  (4, 'PEQUENO');

INSERT INTO categoria_gasto (id_categoria, nombre) VALUES
  (1, 'Alimentacion'),
  (2, 'Medicamentos'),
  (3, 'Mantenimiento'),
  (4, 'Servicios'),
  (5, 'Otros');

INSERT INTO usuario (
  id_usuario,
  nombre,
  email,
  telefono,
  empresa,
  id_estado,
  id_tipo_usuario
) VALUES (
  1,
  'Administrador',
  'admin@gallinas.local',
  NULL,
  'Gallinas',
  1,
  1
);
