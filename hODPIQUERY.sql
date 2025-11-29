CREATE DATABASE PHCU

USE PHCU

CREATE TABLE ROL
(
	IdRol INT PRIMARY KEY IDENTITY(1,1),
	Rol VARCHAR (100)
);

CREATE TABLE AREA(
	IdArea INT PRIMARY KEY IDENTITY(1,1),
	Area VARCHAR(100),
	CamasTotales INT,
	CamasOcupadas INT,
	CamasDisponibles AS (CamasTotales - CamasOcupadas)
);


CREATE TABLE Habitacion(
    IdHabitacion INT PRIMARY KEY IDENTITY(1,1),
    NumeroHabitacion VARCHAR(50),
    IdArea INT,
    Estado VARCHAR(20) DEFAULT 'Disponible',  
    FOREIGN KEY (IdArea) REFERENCES AREA(IdArea)
);



CREATE TABLE Usuarios
(
	IdUusario INT PRIMARY KEY IDENTITY(1,1),
	Nombre VARCHAR(100),
	Apellido VARCHAR(100),
	Email VARCHAR (100),
	Pass VARCHAR (100),
	IdRol INT, FOREIGN KEY (IdRol) REFERENCES ROL (IdRol)
);

CREATE TABLE Doctores(
	IdDoctor INT PRIMARY KEY IDENTITY(1,1),
	Nombre VARCHAR(100),
	Apellido VARCHAR(100),
	Email VARCHAR(100),
	Tel VARCHAR(100),
	IdArea INT, FOREIGN KEY (IdArea) REFERENCES AREA (IdArea),
	Estado VARCHAR (100)
);


CREATE TABLE Paciente(
	IdPaciente INT PRIMARY KEY IDENTITY (1,1),
	Nombre VARCHAR(100),
	ApellidoP VARCHAR(50),
	ApeliidoM VARCHAR (50),
	FechaDeNaciemiento DATE,
	Sexo CHAR(1),
	NSS VARCHAR(15),
	Domicilio VARCHAR(200),
	Diagnostico VARCHAR (100),
	Estado VARCHAR(100),
	FechaIngreso DATE,
	TipoIngreso VARCHAR(100),
	Habitacion VARCHAR (10),
	IdArea INT, FOREIGN KEY (IdArea) REFERENCES AREA (IdArea)
);


CREATE TABLE Recetas (
	IdReceta INT PRIMARY KEY IDENTITY(1,1),
	Fecha DATE,
	IdPaciente INT, FOREIGN KEY (IdPaciente) REFERENCES Paciente (IdPaciente),
	IdDoctor INT, FOREIGN KEY (IdDoctor) REFERENCES Doctores (IdDoctor),
	Diagnostico VARCHAR (100),
	Medicamentos TEXT
);


CREATE TABLE HistorialMedico
(
    IdHistorial INT PRIMARY KEY IDENTITY(1,1),

    IdPaciente INT NOT NULL,        
    IdDoctor INT NOT NULL,          
    FechaConsulta DATETIME NOT NULL,
    
    Diagnostico VARCHAR(500),
    Tratamiento VARCHAR(500),
    Notas VARCHAR(500),

    Presion VARCHAR(20),
    Temperatura DECIMAL(4,1),
    Saturacion INT,
    Peso DECIMAL(5,2),
    Altura DECIMAL(5,2),

    FOREIGN KEY (IdPaciente) REFERENCES Paciente(IdPaciente),
    FOREIGN KEY (IdDoctor) REFERENCES Doctores(IdDoctor)
);

CREATE TABLE NotasMedicas(
	IdNotas INT PRIMARY KEY IDENTITY(1,1),
	IdDoctor INT, FOREIGN KEY (IdDoctor) REFERENCES Doctores(IdDoctor),	
	IdPaciente INT, FOREIGN KEY (IdPaciente) REFERENCES Paciente (IdPaciente),
	Fecha DATETIME,
	Diagnostico VARCHAR(100),
	Nota TEXT
);

CREATE TABLE RecetasSurtidas
(
	IdRecetaSurtida INT PRIMARY KEY IDENTITY (1,1),
	IdRecetas INT, FOREIGN KEY (IdRecetas) REFERENCES Recetas (IdReceta),
	Fecha DATE
);

CREATE TABLE Almacen(
	IdMedicamento INT PRIMARY KEY IDENTITY (1,1),
	Nombre VARCHAR(100),
	Categoria VARCHAR(100),
	Cantidad INT,
	Lote VARCHAR(100),
	FechaCadu VARCHAR(100),
	Estado VARCHAR(100)
);


CREATE TRIGGER trg_update_estado
ON Almacen
AFTER UPDATE
AS
BEGIN
    UPDATE Almacen
    SET Estado =
        CASE
            WHEN Cantidad <= 0 THEN 'Agotado'
            WHEN Cantidad <= 20 THEN 'Por terminarse'
            WHEN Cantidad <= 29 THEN 'Baja'
            ELSE 'Disponible'
        END
    WHERE IdMedicamento IN (SELECT IdMedicamento FROM inserted);
END;

CREATE TABLE MedicamentoReceta(
    IdMediReceta INT PRIMARY KEY IDENTITY(1,1),
    IdReceta INT,
    IdMedicamento INT,
    CantidadUsada INT NOT NULL,

    FOREIGN KEY (IdReceta) REFERENCES Recetas(IdReceta),
    FOREIGN KEY (IdMedicamento) REFERENCES Almacen(IdMedicamento)
);

CREATE TRIGGER trg_restarmedicamento
ON MedicamentoReceta
AFTER INSERT
AS
BEGIN
    UPDATE A
    SET A.Cantidad = A.Cantidad - I.CantidadUsada
    FROM Almacen A
    INNER JOIN inserted I
        ON A.IdMedicamento = I.IdMedicamento;
END;


CREATE TABLE Enfermeros
(
	IdEnfermero INT PRIMARY KEY IDENTITY (1,1),
	Nonmbre VARCHAR(100),
	ApellidoP VARCHAR(100),
	ApellidoM VARCHAR(100),
	IdArea INT,FOREIGN KEY (IdArea) REFERENCES AREA (IdArea)
);

CREATE TABLE AsignacionEnfermeroHabitacion (
    IdAsignacion INT PRIMARY KEY IDENTITY(1,1),
    IdEnfermero INT NOT NULL,
    IdHabitacion INT NOT NULL,
    Turno VARCHAR(20) NOT NULL, 
    FechaAsignacion DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (IdEnfermero) REFERENCES Enfermeros(IdEnfermero),
    FOREIGN KEY (IdHabitacion) REFERENCES Habitacion(IdHabitacion)
);

CREATE TABLE SignosVitales 
(
    IdSVitales INT PRIMARY KEY IDENTITY (1,1),
    IdPaciente INT NOT NULL,
    FechaDeMedicion DATETIME DEFAULT GETDATE(),
    Temperatura DECIMAL(4,1),      
    PresionSistolica SMALLINT,     
    PresionDiastolica SMALLINT,    
    FrecuenciaCardiaca SMALLINT,   
    Oxigenacion TINYINT,           
    FOREIGN KEY (IdPaciente) REFERENCES Paciente(IdPaciente)
);



 INSERT INTO AREA (Area, CamasTotales, CamasOcupadas)
VALUES
('MEDICINA INTERNA', 70, 0),
('CIRUGIA GENERAL', 70, 0),
('PEDIATRIA', 70, 0),
('OBSTETRICIA', 70, 0),
('CUIDADOS INTENSIVOS', 70, 0),
('NEONATOLOGIA', 70, 0),
('ONCOLOGIA', 70, 0),
('TRAUMATOLOGIA', 70, 0),
('OBSERVACION', 70, 0);


INSERT INTO ROL (Rol)
VALUES
('Alimentacion'),
('Administracion'),
('AdminSistema'),
('Admision'),
('Enfermeria'),
('Farmacia'),
('Finanzas'),
('Medico'),
('Recepcion');


INSERT INTO Habitacion (NumeroHabitacion, IdArea, Estado) VALUES
-- MEDICINA INTERNA (1)
('MED 001', 1, 'Disponible'),
('MED 002', 1, 'Disponible'),
('MED 003', 1, 'Disponible'),
('MED 004', 1, 'Disponible'),
('MED 005', 1, 'Disponible'),
('MED 006', 1, 'Disponible'),
('MED 007', 1, 'Disponible'),
('MED 008', 1, 'Disponible'),
('MED 009', 1, 'Disponible'),
('MED 010', 1, 'Disponible'),
('MED 011', 1, 'Disponible'),
('MED 012', 1, 'Disponible'),
('MED 013', 1, 'Disponible'),
('MED 014', 1, 'Disponible'),
('MED 015', 1, 'Disponible'),
('MED 016', 1, 'Disponible'),
('MED 017', 1, 'Disponible'),
('MED 018', 1, 'Disponible'),
('MED 019', 1, 'Disponible'),
('MED 020', 1, 'Disponible'),

-- CIRUGÍA GENERAL (2)
('CIR 001', 2, 'Disponible'),
('CIR 002', 2, 'Disponible'),
('CIR 003', 2, 'Disponible'),
('CIR 004', 2, 'Disponible'),
('CIR 005', 2, 'Disponible'),
('CIR 006', 2, 'Disponible'),
('CIR 007', 2, 'Disponible'),
('CIR 008', 2, 'Disponible'),
('CIR 009', 2, 'Disponible'),
('CIR 010', 2, 'Disponible'),
('CIR 011', 2, 'Disponible'),
('CIR 012', 2, 'Disponible'),
('CIR 013', 2, 'Disponible'),
('CIR 014', 2, 'Disponible'),
('CIR 015', 2, 'Disponible'),
('CIR 016', 2, 'Disponible'),
('CIR 017', 2, 'Disponible'),
('CIR 018', 2, 'Disponible'),
('CIR 019', 2, 'Disponible'),
('CIR 020', 2, 'Disponible'),

-- PEDIATRÍA (3)
('PED 001', 3, 'Disponible'),
('PED 002', 3, 'Disponible'),
('PED 003', 3, 'Disponible'),
('PED 004', 3, 'Disponible'),
('PED 005', 3, 'Disponible'),
('PED 006', 3, 'Disponible'),
('PED 007', 3, 'Disponible'),
('PED 008', 3, 'Disponible'),
('PED 009', 3, 'Disponible'),
('PED 010', 3, 'Disponible'),
('PED 011', 3, 'Disponible'),
('PED 012', 3, 'Disponible'),
('PED 013', 3, 'Disponible'),
('PED 014', 3, 'Disponible'),
('PED 015', 3, 'Disponible'),
('PED 016', 3, 'Disponible'),
('PED 017', 3, 'Disponible'),
('PED 018', 3, 'Disponible'),
('PED 019', 3, 'Disponible'),
('PED 020', 3, 'Disponible'),

-- OBSTETRICIA (4)
('OBS 001', 4, 'Disponible'),
('OBS 002', 4, 'Disponible'),
('OBS 003', 4, 'Disponible'),
('OBS 004', 4, 'Disponible'),
('OBS 005', 4, 'Disponible'),
('OBS 006', 4, 'Disponible'),
('OBS 007', 4, 'Disponible'),
('OBS 008', 4, 'Disponible'),
('OBS 009', 4, 'Disponible'),
('OBS 010', 4, 'Disponible'),
('OBS 011', 4, 'Disponible'),
('OBS 012', 4, 'Disponible'),
('OBS 013', 4, 'Disponible'),
('OBS 014', 4, 'Disponible'),
('OBS 015', 4, 'Disponible'),
('OBS 016', 4, 'Disponible'),
('OBS 017', 4, 'Disponible'),
('OBS 018', 4, 'Disponible'),
('OBS 019', 4, 'Disponible'),
('OBS 020', 4, 'Disponible'),

-- UCI (5)
('UCI 001', 5, 'Disponible'),
('UCI 002', 5, 'Disponible'),
('UCI 003', 5, 'Disponible'),
('UCI 004', 5, 'Disponible'),
('UCI 005', 5, 'Disponible'),
('UCI 006', 5, 'Disponible'),
('UCI 007', 5, 'Disponible'),
('UCI 008', 5, 'Disponible'),
('UCI 009', 5, 'Disponible'),
('UCI 010', 5, 'Disponible'),
('UCI 011', 5, 'Disponible'),
('UCI 012', 5, 'Disponible'),
('UCI 013', 5, 'Disponible'),
('UCI 014', 5, 'Disponible'),
('UCI 015', 5, 'Disponible'),
('UCI 016', 5, 'Disponible'),
('UCI 017', 5, 'Disponible'),
('UCI 018', 5, 'Disponible'),
('UCI 019', 5, 'Disponible'),
('UCI 020', 5, 'Disponible'),

-- NEONATOLOGÍA (6)
('NEON 001', 6, 'Disponible'),
('NEON 002', 6, 'Disponible'),
('NEON 003', 6, 'Disponible'),
('NEON 004', 6, 'Disponible'),
('NEON 005', 6, 'Disponible'),
('NEON 006', 6, 'Disponible'),
('NEON 007', 6, 'Disponible'),
('NEON 008', 6, 'Disponible'),
('NEON 009', 6, 'Disponible'),
('NEON 010', 6, 'Disponible'),
('NEON 011', 6, 'Disponible'),
('NEON 012', 6, 'Disponible'),
('NEON 013', 6, 'Disponible'),
('NEON 014', 6, 'Disponible'),
('NEON 015', 6, 'Disponible'),
('NEON 016', 6, 'Disponible'),
('NEON 017', 6, 'Disponible'),
('NEON 018', 6, 'Disponible'),
('NEON 019', 6, 'Disponible'),
('NEON 020', 6, 'Disponible'),

-- ONCOLOGÍA (7)
('ONC 001', 7, 'Disponible'),
('ONC 002', 7, 'Disponible'),
('ONC 003', 7, 'Disponible'),
('ONC 004', 7, 'Disponible'),
('ONC 005', 7, 'Disponible'),
('ONC 006', 7, 'Disponible'),
('ONC 007', 7, 'Disponible'),
('ONC 008', 7, 'Disponible'),
('ONC 009', 7, 'Disponible'),
('ONC 010', 7, 'Disponible'),
('ONC 011', 7, 'Disponible'),
('ONC 012', 7, 'Disponible'),
('ONC 013', 7, 'Disponible'),
('ONC 014', 7, 'Disponible'),
('ONC 015', 7, 'Disponible'),
('ONC 016', 7, 'Disponible'),
('ONC 017', 7, 'Disponible'),
('ONC 018', 7, 'Disponible'),
('ONC 019', 7, 'Disponible'),
('ONC 020', 7, 'Disponible'),

-- TRAUMATOLOGÍA (8)
('TRAU 001', 8, 'Disponible'),
('TRAU 002', 8, 'Disponible'),
('TRAU 003', 8, 'Disponible'),
('TRAU 004', 8, 'Disponible'),
('TRAU 005', 8, 'Disponible'),
('TRAU 006', 8, 'Disponible'),
('TRAU 007', 8, 'Disponible'),
('TRAU 008', 8, 'Disponible'),
('TRAU 009', 8, 'Disponible'),
('TRAU 010', 8, 'Disponible'),
('TRAU 011', 8, 'Disponible'),
('TRAU 012', 8, 'Disponible'),
('TRAU 013', 8, 'Disponible'),
('TRAU 014', 8, 'Disponible'),
('TRAU 015', 8, 'Disponible'),
('TRAU 016', 8, 'Disponible'),
('TRAU 017', 8, 'Disponible'),
('TRAU 018', 8, 'Disponible'),
('TRAU 019', 8, 'Disponible'),
('TRAU 020', 8, 'Disponible'),

-- OBSERVACIÓN (9)
('OBSCORTA 001', 9, 'Disponible'),
('OBSCORTA 002', 9, 'Disponible'),
('OBSCORTA 003', 9, 'Disponible'),
('OBSCORTA 004', 9, 'Disponible'),
('OBSCORTA 005', 9, 'Disponible'),
('OBSCORTA 006', 9, 'Disponible'),
('OBSCORTA 007', 9, 'Disponible'),
('OBSCORTA 008', 9, 'Disponible'),
('OBSCORTA 009', 9, 'Disponible'),
('OBSCORTA 010', 9, 'Disponible'),
('OBSCORTA 011', 9, 'Disponible'),
('OBSCORTA 012', 9, 'Disponible'),
('OBSCORTA 013', 9, 'Disponible'),
('OBSCORTA 014', 9, 'Disponible'),
('OBSCORTA 015', 9, 'Disponible'),
('OBSCORTA 016', 9, 'Disponible'),
('OBSCORTA 017', 9, 'Disponible'),
('OBSCORTA 018', 9, 'Disponible'),
('OBSCORTA 019', 9, 'Disponible'),
('OBSCORTA 020', 9, 'Disponible');


INSERT INTO Usuarios(Nombre, Apellido, Email, Pass, IdRol) VALUES
(N'Alejandro', N'Luna', 'alejandro_luna@sistema.com', 'admin123', 3),

(N'Ana', N'González', 'ana.gonzalez@hospital.com', 'admin2025', 2),
(N'Luis', N'Martínez', 'luis.martinez@hospital.com', 'admin2025', 2),

(N'María', N'Torres', 'maria.torres@alimentacion.com', 'alimento1', 1),
(N'Jorge', N'Campos', 'jorge.campos@alimentacion.com', 'alimento2', 1),

(N'Patricia', N'Lopez', 'patricia.lopez@enfermeria.com', 'enf123', 5),
(N'Diana', N'Reyes', 'diana.reyes@enfermeria.com', 'enf123', 5),
(N'Carmen', N'Flores', 'carmen.flores@enfermeria.com', 'enf123', 5),

(N'Rafael', N'Mendoza', 'rafael.mendoza@farmacia.com', 'farm2025', 6),
(N'Julia', N'Salazar', 'julia.salazar@farmacia.com', 'farm2025', 6),

(N'Héctor', N'Villegas', 'hector.villegas@finanzas.com', 'fin2025', 7),
(N'Lorena', N'Hernández', 'lorena.hernandez@finanzas.com', 'fin2025', 7),

(N'Miguel', N'Ortega', 'miguel.ortega@medicos.com', 'medico123', 8),
(N'Esteban', N'Santos', 'esteban.santos@medicos.com', 'medico123', 8),
(N'Valeria', N'Suárez', 'valeria.suarez@medicos.com', 'medico123', 8),

(N'Roberto', N'Aguilar', 'roberto.aguilar@recepcion.com', 'recep1', 9),
(N'Elisa', N'Domínguez', 'elisa.dominguez@recepcion.com', 'recep1', 9),
(N'Paola', N'Navarro', 'paola.navarro@recepcion.com', 'recep1', 9),

(N'Fernando', N'Pérez', 'fernando.perez@admision.com', 'admision2025', 4),
(N'Beatriz', N'Castro', 'beatriz.castro@admision.com', 'admision2025', 4);



 INSERT INTO Doctores (Nombre, Apellido, Email, Tel, IdArea, Estado) VALUES
-- Medicina Interna (IdArea = 1)
('Héctor', 'Ramírez', 'hector.ramirez@hospital.com', '5511223344', 1, 'Activo'),
('Laura', 'Gómez', 'laura.gomez@hospital.com', '5522334455', 1, 'Activo'),
('Julio', 'Martínez', 'julio.martinez@hospital.com', '5511987623', 1, 'Activo'),

-- Cirugía General (IdArea = 2)
('Carlos', 'Santos', 'carlos.santos@hospital.com', '5533445566', 2, 'Activo'),
('Mariana', 'López', 'mariana.lopez@hospital.com', '5544556677', 2, 'Activo'),
('Rogelio', 'Vargas', 'rogelio.vargas@hospital.com', '5577123499', 2, 'Activo'),

-- Pediatría (IdArea = 3)
('Fernando', 'Ríos', 'fernando.rios@hospital.com', '5555667788', 3, 'Activo'),
('Patricia', 'Nava', 'patricia.nava@hospital.com', '5566778899', 3, 'Activo'),
('Iván', 'Torres', 'ivan.torres@hospital.com', '5512349988', 3, 'Activo'),

-- Obstetricia (IdArea = 4)
('Ricardo', 'Mendoza', 'ricardo.mendoza@hospital.com', '5577889900', 4, 'Activo'),
('Claudia', 'Silva', 'claudia.silva@hospital.com', '5577001122', 4, 'Activo'),

-- Cuidados Intensivos (IdArea = 5)
('Ana', 'Villalobos', 'ana.villalobos@hospital.com', '5588990011', 5, 'Activo'),
('Sergio', 'Delgado', 'sergio.delgado@hospital.com', '5588123490', 5, 'Activo'),
('Monserrat', 'Reyes', 'monserrat.reyes@hospital.com', '5588234511', 5, 'Activo'),

-- Neonatología (IdArea = 6)
('Jorge', 'Herrera', 'jorge.herrera@hospital.com', '5599001122', 6, 'Activo'),
('Elena', 'Cortés', 'elena.cortes@hospital.com', '5599456781', 6, 'Activo'),

-- Oncología (IdArea = 7)
('Valeria', 'Pérez', 'valeria.perez@hospital.com', '5500112233', 7, 'Activo'),
('Gabriel', 'Sáenz', 'gabriel.saenz@hospital.com', '5500345678', 7, 'Activo'),

-- Traumatología (IdArea = 8)
('Marco', 'Aguirre', 'marco.aguirre@hospital.com', '5511229988', 8, 'Activo'),

-- Observación (IdArea = 9)
('Sofía', 'Navarro', 'sofia.navarro@hospital.com', '5522987645', 9, 'Activo');


INSERT INTO Paciente (Nombre, ApellidoP, ApeliidoM, FechaDeNaciemiento, Sexo, NSS, Domicilio, Diagnostico, Estado, FechaIngreso, TipoIngreso, Habitacion, IdArea)
VALUES
('María', 'González', 'López', '1990-03-12', 'F', '12345678901', 'Av. Reforma 120', 'Gripe severa', 'Hospitalizado', '2025-01-05', 'Urgencia', 'MED 012', 1),
('Luis', 'Martínez', 'Castro', '1985-07-22', 'M', '23456789012', 'Calle Robles 45', 'Apendicitis', 'Hospitalizado', '2025-01-06', 'Urgencia', 'CIR 003', 2),
('Ana', 'Hernández', 'Ruiz', '2015-11-08', 'F', '34567890123', 'Col. Centro 89', 'Fiebre alta', 'Hospitalizado', '2025-01-07', 'Urgencia', 'PED 014', 3),
('José', 'Ramírez', 'Torres', '1996-02-19', 'M', '45678901234', 'Av. Hidalgo 300', 'Trabajo de parto', 'Hospitalizado', '2025-01-08', 'Programado', 'OBS 020', 4),
('Lucía', 'Vargas', 'Mena', '1994-05-11', 'F', '56789012345', 'Villa Verde 10', 'Insuficiencia respiratoria', 'Crítico', '2025-01-09', 'Urgencia', 'UCI 007', 5),

('Camila', 'Salinas', 'Ortega', '2024-11-10', 'F', '67890123456', 'Barrio Norte 14', 'Ictericia neonatal', 'Hospitalizado', '2025-01-10', 'Urgencia', 'NEON 002', 6),
('Rafael', 'Pérez', 'Juárez', '1970-03-29', 'M', '78901234567', 'Calle Luna 77', 'Cáncer de colon', 'Hospitalizado', '2025-01-11', 'Programado', 'ONC 018', 7),
('Diana', 'Suárez', 'Beltrán', '1988-12-01', 'F', '89012345678', 'Camino Real 59', 'Fractura de tibia', 'Hospitalizado', '2025-01-11', 'Urgencia', 'TRAU 006', 8),
('Miguel', 'Flores', 'Ramírez', '1999-06-14', 'M', '90123456789', 'Col. Mirador 33', 'Observación general', 'Estable', '2025-01-12', 'Urgencia', 'OBSCORTA 012', 9),
('Sofía', 'Navarro', 'Reyes', '2012-08-30', 'F', '11223344556', 'Priv. Lago Azul 22', 'Asma aguda', 'Hospitalizado', '2025-01-12', 'Urgencia', 'PED 020', 3),

('Fernando', 'Aguilar', 'Cano', '1983-09-16', 'M', '22334455667', 'Col. Industrial 51', 'Neumonía', 'Hospitalizado', '2025-01-13', 'Urgencia', 'MED 030', 1),
('Elena', 'Domínguez', 'Soto', '2001-01-07', 'F', '33445566778', 'Calle Sol 5', 'Colecistitis', 'Hospitalizado', '2025-01-13', 'Urgencia', 'CIR 010', 2),
('Pedro', 'Mora', 'García', '2010-04-20', 'M', '44556677889', 'Col. Jardines 109', 'Dolor abdominal', 'Hospitalizado', '2025-01-14', 'Urgencia', 'PED 033', 3),
('Carolina', 'Gómez', 'Rivera', '1992-10-10', 'F', '55667788990', 'Los Pinos 80', 'Preeclampsia', 'Crítico', '2025-01-14', 'Urgencia', 'OBS 005', 4),
('Andrés', 'Mejía', 'Campos', '2000-05-18', 'M', '66778899001', 'Av. del Trabajo 300', 'Shock séptico', 'Crítico', '2025-01-15', 'Urgencia', 'UCI 001', 5),

('Isabella', 'Ríos', 'Alarcon', '2025-01-01', 'F', '77889900112', 'Col. Jardín Sur 16', 'Bajo peso', 'Hospitalizado', '2025-01-15', 'Urgencia', 'NEON 015', 6),
('Marco', 'López', 'Villaseñor', '1968-09-25', 'M', '88990011223', 'Calle Norte 52', 'Leucemia', 'Hospitalizado', '2025-01-15', 'Programado', 'ONC 025', 7),
('Julia', 'Santos', 'Vega', '1978-03-04', 'F', '99001122334', 'Av. Reforma 222', 'Trauma craneal', 'Crítico', '2025-01-16', 'Urgencia', 'TRAU 009', 8),
('Emilio', 'Carranza', 'Paredes', '2004-12-29', 'M', '10111213141', 'Priv. Encino 99', 'Dolor torácico', 'Estable', '2025-01-16', 'Urgencia', 'OBSCORTA 040', 9),
('Natalia', 'Cervantes', 'Moya', '1997-07-22', 'F', '12131415161', 'Col. Providencia 19', 'Gastroenteritis', 'Hospitalizado', '2025-01-17', 'Urgencia', 'MED 050', 1);




INSERT INTO Almacen (Nombre, Categoria, Cantidad, Lote, FechaCadu, Estado) VALUES
('Paracetamol 500mg', 'Analgesico', 100, 'L001', '2026-03-01', 'Disponible'),
('Ibuprofeno 400mg', 'Analgesico', 80, 'L002', '2026-06-15', 'Disponible'),
('Amoxicilina 500mg', 'Antibiotico', 120, 'L003', '2025-12-30', 'Disponible'),
('Azitromicina 250mg', 'Antibiotico', 90, 'L004', '2026-05-20', 'Disponible'),
('Cefalexina 500mg', 'Antibiotico', 75, 'L005', '2026-08-10', 'Disponible'),
('Metformina 850mg', 'Antidiabetico', 60, 'L006', '2027-01-15', 'Disponible'),
('Insulina NPH 100U/ml', 'Antidiabetico', 50, 'L007', '2025-11-30', 'Disponible'),
('Omeprazol 20mg', 'Gastrointestinal', 110, 'L008', '2026-07-25', 'Disponible'),
('Ranitidina 150mg', 'Gastrointestinal', 70, 'L009', '2026-04-30', 'Disponible'),
('Loratadina 10mg', 'Antialergico', 95, 'L010', '2026-09-12', 'Disponible'),
('Dexametasona 4mg', 'Corticosteroide', 55, 'L011', '2026-03-30', 'Disponible'),
('Prednisona 10mg', 'Corticosteroide', 65, 'L012', '2026-08-18', 'Disponible'),
('Salbutamol inhalador', 'Broncodilatador', 120, 'L013', '2026-05-05', 'Disponible'),
('Budesonida inhalador', 'Broncodilatador', 80, 'L014', '2026-10-22', 'Disponible'),
('Furosemida 40mg', 'Diuretico', 70, 'L015', '2026-12-01', 'Disponible'),
('Hidroclorotiazida 25mg', 'Diuretico', 60, 'L016', '2026-09-30', 'Disponible'),
('Enalapril 10mg', 'Antihipertensivo', 90, 'L017', '2026-11-15', 'Disponible'),
('Losartán 50mg', 'Antihipertensivo', 85, 'L018', '2026-06-30', 'Disponible'),
('Clopidogrel 75mg', 'Anticoagulante', 100, 'L019', '2026-05-15', 'Disponible'),
('Warfarina 5mg', 'Anticoagulante', 60, 'L020', '2026-08-20', 'Disponible'),
('Atorvastatina 20mg', 'Hipolipemiante', 110, 'L021', '2026-12-31', 'Disponible'),
('Simvastatina 20mg', 'Hipolipemiante', 100, 'L022', '2026-07-07', 'Disponible'),
('Levotiroxina 50mcg', 'Hormona', 75, 'L023', '2026-09-10', 'Disponible'),
('Omeprazol 40mg', 'Gastrointestinal', 80, 'L024', '2026-06-25', 'Disponible'),
('Metoclopramida 10mg', 'Gastrointestinal', 60, 'L025', '2026-11-12', 'Disponible'),
('Clorfenamina 4mg', 'Antialergico', 90, 'L026', '2026-04-30', 'Disponible'),
('Ketorolaco 10mg', 'Analgesico', 70, 'L027', '2026-03-28', 'Disponible'),
('Tramadol 50mg', 'Analgesico', 80, 'L028', '2026-08-05', 'Disponible'),
('Nitroglicerina 0.4mg', 'Cardiaco', 50, 'L029', '2026-12-15', 'Disponible'),
('Aspirina 100mg', 'Anticoagulante', 120, 'L030', '2026-09-22', 'Disponible'),
('Alprazolam 0.5mg', 'Ansiolitico', 70, 'L031', '2026-05-18', 'Disponible'),
('Diazepam 5mg', 'Ansiolitico', 65, 'L032', '2026-07-20', 'Disponible'),
('Lorazepam 2mg', 'Ansiolitico', 50, 'L033', '2026-06-15', 'Disponible'),
('Fluoxetina 20mg', 'Antidepresivo', 90, 'L034', '2026-11-10', 'Disponible'),
('Sertralina 50mg', 'Antidepresivo', 85, 'L035', '2026-12-01', 'Disponible'),
('Metoprolol 50mg', 'Cardiaco', 100, 'L036', '2026-08-30', 'Disponible'),
('Atenolol 50mg', 'Cardiaco', 95, 'L037', '2026-05-25', 'Disponible'),
('Clindamicina 300mg', 'Antibiotico', 70, 'L038', '2026-10-15', 'Disponible'),
('Gentamicina 80mg', 'Antibiotico', 60, 'L039', '2026-09-05', 'Disponible'),
('Acetaminofén 325mg', 'Analgesico', 110, 'L040', '2026-07-30', 'Disponible'),
('Glibenclamida 5mg', 'Antidiabetico', 80, 'L041', '2026-06-10', 'Disponible'),
('Insulina Regular 100U/ml', 'Antidiabetico', 50, 'L042', '2026-11-30', 'Disponible'),
('Rifaximina 200mg', 'Antibiotico', 70, 'L043', '2026-05-12', 'Disponible'),
('Loperamida 2mg', 'Gastrointestinal', 90, 'L044', '2026-08-22', 'Disponible'),
('Levotiroxina 100mcg', 'Hormona', 65, 'L045', '2026-09-18', 'Disponible'),
('Omeprazol 20mg caps', 'Gastrointestinal', 100, 'L046', '2026-12-01', 'Disponible'),
('Claritromicina 500mg', 'Antibiotico', 80, 'L047', '2026-07-15', 'Disponible'),
('Prednisona 20mg', 'Corticosteroide', 70, 'L048', '2026-05-10', 'Disponible'),
('Fluticasona inhalador', 'Broncodilatador', 50, 'L049', '2026-08-30', 'Disponible'),
('Salbutamol jarabe 2mg/ml', 'Broncodilatador', 60, 'L050', '2026-11-05', 'Disponible');


INSERT INTO Enfermeros (Nonmbre, ApellidoP, ApellidoM, IdArea) VALUES
('Patricia', 'Lopez', 'Gomez', 1),
('Diana', 'Reyes', 'Martinez', 1),
('Carmen', 'Flores', 'Sanchez', 1),
('Miguel', 'Hernandez', 'Torres', 2),
('Laura', 'Ramirez', 'Vargas', 2),
('Luis', 'Pérez', 'Gonzalez', 2),
('Ana', 'Cruz', 'Lopez', 3),
('Fernando', 'Ortiz', 'Santos', 3),
('Maria', 'Dominguez', 'Navarro', 3),
('Claudia', 'Mendoza', 'Paredes', 4),
('Sofia', 'Vargas', 'Reyes', 4),
('Rosa', 'Gomez', 'Lopez', 4),
('Juan', 'Ramirez', 'Torres', 5),
('Valeria', 'Silva', 'Castro', 5),
('Carlos', 'Pérez', 'Lopez', 5),
('Isabella', 'Mora', 'Ríos', 6),
('Gabriela', 'Navarro', 'Salinas', 6),
('Diego', 'Vega', 'Cruz', 6),
('Valeria', 'Gómez', 'Pérez', 7),
('Mariana', 'Santos', 'Torres', 7),
('Ricardo', 'Dominguez', 'Vargas', 7),
('Sergio', 'Lopez', 'Martinez', 8),
('Paola', 'Gonzalez', 'Ortiz', 8),
('Fernando', 'Hernandez', 'Silva', 8),
('Lucia', 'Torres', 'Reyes', 9),
('Andres', 'Mendoza', 'Cruz', 9),
('Gabriela', 'Ramirez', 'Lopez', 9);

-- MEDICINA INTERNA (IdArea = 1)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(1, 1, 'Mañana'),
(1, 2, 'Tarde'),
(2, 3, 'Mañana'),
(2, 4, 'Tarde'),
(3, 5, 'Noche'),
(3, 6, 'Noche');

-- CIRUGIA GENERAL (IdArea = 2)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(4, 21, 'Mañana'),
(4, 22, 'Tarde'),
(5, 23, 'Mañana'),
(5, 24, 'Tarde'),
(6, 25, 'Noche'),
(6, 26, 'Noche');

-- PEDIATRIA (IdArea = 3)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(7, 41, 'Mañana'),
(7, 42, 'Tarde'),
(8, 43, 'Mañana'),
(8, 44, 'Tarde'),
(9, 45, 'Noche'),
(9, 46, 'Noche');

-- OBSTETRICIA (IdArea = 4)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(10, 61, 'Mañana'),
(10, 62, 'Tarde'),
(11, 63, 'Mañana'),
(11, 64, 'Tarde'),
(12, 65, 'Noche'),
(12, 66, 'Noche');

-- CUIDADOS INTENSIVOS (IdArea = 5)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(13, 81, 'Mañana'),
(13, 82, 'Tarde'),
(14, 83, 'Mañana'),
(14, 84, 'Tarde'),
(15, 85, 'Noche'),
(15, 86, 'Noche');

-- NEONATOLOGIA (IdArea = 6)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(16, 101, 'Mañana'),
(16, 102, 'Tarde'),
(17, 103, 'Mañana'),
(17, 104, 'Tarde'),
(18, 105, 'Noche'),
(18, 106, 'Noche');

-- ONCOLOGIA (IdArea = 7)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(19, 121, 'Mañana'),
(19, 122, 'Tarde'),
(20, 123, 'Mañana'),
(20, 124, 'Tarde'),
(21, 125, 'Noche'),
(21, 126, 'Noche');

-- TRAUMATOLOGIA (IdArea = 8)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(22, 141, 'Mañana'),
(22, 142, 'Tarde'),
(23, 143, 'Mañana'),
(23, 144, 'Tarde'),
(24, 145, 'Noche'),
(24, 146, 'Noche');

-- OBSERVACION (IdArea = 9)
INSERT INTO AsignacionEnfermeroHabitacion (IdEnfermero, IdHabitacion, Turno)
VALUES
(25, 161, 'Mañana'),
(25, 162, 'Tarde'),
(26, 163, 'Mañana'),
(26, 164, 'Tarde'),
(27, 165, 'Noche'),
(27, 166, 'Noche');




