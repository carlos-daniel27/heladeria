create database uno;
use uno;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido_paterno VARCHAR(50) NOT NULL,
    apellido_materno VARCHAR(50),
    email VARCHAR(100) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL,
    direccion VARCHAR(255),
    fecha_nacimiento DATE,
    telefono VARCHAR(15),
    usuario_tipo ENUM('admin', 'cliente') NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    id_categoria INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

CREATE TABLE imagenes_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT,
    url_imagen VARCHAR(255) NOT NULL,
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_producto) REFERENCES productos(id)
);

CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'procesando', 'completado', 'cancelado') NOT NULL,
    direccion_envio VARCHAR(255),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

CREATE TABLE detalle_pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_producto INT,
    cantidad INT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) AS (cantidad * precio),
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id),
    FOREIGN KEY (id_producto) REFERENCES productos(id)
);

CREATE TABLE opiniones_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT,
    id_usuario INT,
    calificacion INT CHECK (calificacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha_opinion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_producto) REFERENCES productos(id),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

CREATE TABLE cupones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    descuento DECIMAL(5, 2) NOT NULL,
    fecha_expiracion DATE,
    activo BOOLEAN DEFAULT TRUE
);

CREATE TABLE usos_cupones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_cupon INT,
    fecha_uso TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id),
    FOREIGN KEY (id_cupon) REFERENCES cupones(id)
);

CREATE TABLE configuraciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(255) NOT NULL UNIQUE,
    valor VARCHAR(255) NOT NULL
);

INSERT INTO configuraciones (clave, valor) VALUES
('colorBoton', '#28a745'),
('fuente', 'Arial'),
('tamanoFuente', '16');



-- Insertar datos en la tabla usuarios
INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, email, contraseña, direccion, fecha_nacimiento, telefono, usuario_tipo)
VALUES 
('Carlos', 'Gonzalez', 'Perez', 'carlos@example.com', 'contraseña123', 'Av. Siempre Viva 123', '1985-05-15', '123456789', 'admin'),
('Maria', 'Lopez', 'Hernandez', 'maria@example.com', 'contraseña123', 'Calle Falsa 456', '1990-03-22', '987654321', 'cliente'),
('Juan', 'Martinez', 'Rodriguez', 'juan@example.com', 'contraseña123', 'Av. Principal 789', '1978-11-30', '456789123', 'cliente');

-- Insertar datos en la tabla categorias
INSERT INTO categorias (nombre, descripcion)
VALUES 
('Helados', 'Categoría de helados variados'),
('Dulces', 'Categoría de dulces y golosinas'),
('Chocolates', 'Categoría de chocolates diversos');

-- Insertar datos en la tabla productos
INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria)
VALUES 
('Helado de Vainilla', 'Helado de vainilla cremoso', 5.99, 50, 1),
('Helado de Chocolate', 'Helado de chocolate intenso', 6.49, 40, 1),
('Gomitas de Frutas', 'Gomitas con sabor a frutas', 3.99, 100, 2),
('Barra de Chocolate', 'Barra de chocolate amargo', 2.99, 80, 3);

-- Insertar datos en la tabla imagenes_productos
INSERT INTO imagenes_productos (id_producto, url_imagen)
VALUES 
(1, 'imagenes/helado_vainilla.jpg'),
(2, 'imagenes/helado_chocolate.jpg'),
(3, 'imagenes/gomitas_frutas.jpg'),
(4, 'imagenes/barra_chocolate.jpg');

-- Insertar datos en la tabla pedidos
INSERT INTO pedidos (id_usuario, total, estado, direccion_envio)
VALUES 
(2, 15.97, 'completado', 'Calle Falsa 456'),
(3, 8.98, 'pendiente', 'Av. Principal 789');

-- Insertar datos en la tabla detalle_pedidos
INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio)
VALUES 
(1, 1, 2, 5.99),
(1, 3, 1, 3.99),
(2, 4, 3, 2.99);

-- Insertar datos en la tabla opiniones_productos
INSERT INTO opiniones_productos (id_producto, id_usuario, calificacion, comentario)
VALUES 
(1, 2, 5, 'Delicioso helado de vainilla'),
(4, 3, 4, 'Buen chocolate, pero un poco amargo para mi gusto');

-- Insertar datos en la tabla cupones
INSERT INTO cupones (codigo, descripcion, descuento, fecha_expiracion)
VALUES 
('DESCUENTO10', '10% de descuento en la próxima compra', 10.00, '2024-12-31'),
('ENVIOGRATIS', 'Envío gratis en compras mayores a $50', 0.00, '2024-12-31');

-- Insertar datos en la tabla usos_cupones
INSERT INTO usos_cupones (id_pedido, id_cupon)
VALUES 
(1, 1);

