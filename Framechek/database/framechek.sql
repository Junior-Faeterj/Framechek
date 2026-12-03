CREATE DATABASE IF NOT EXISTS framechek CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE framechek;

CREATE TABLE IF NOT EXISTS categories (
    id   INT          NOT NULL AUTO_INCREMENT,
    name VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS components (
    id          INT            NOT NULL AUTO_INCREMENT,
    category_id INT            NOT NULL,
    name        VARCHAR(255)   NOT NULL,
    brand       VARCHAR(100)   NOT NULL,
    model       VARCHAR(100)   NOT NULL,
    price       DECIMAL(10,2)  NOT NULL,
    description TEXT,
    created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_components_category FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS specifications (
    id           INT          NOT NULL AUTO_INCREMENT,
    component_id INT          NOT NULL,
    spec_name    VARCHAR(100) NOT NULL,
    spec_value   VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_specs_component FOREIGN KEY (component_id) REFERENCES components (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS performance_tests (
    id           INT          NOT NULL AUTO_INCREMENT,
    component_id INT          NOT NULL,
    test_name    VARCHAR(100) NOT NULL,
    test_result  VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_tests_component FOREIGN KEY (component_id) REFERENCES components (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO categories (name) VALUES
    ('GPU'),
    ('CPU'),
    ('RAM'),
    ('PSU'),
    ('Motherboard');

INSERT INTO components (category_id, name, brand, model, price, description) VALUES
    ((SELECT id FROM categories WHERE name = 'GPU'), 'GeForce RTX 4090',       'NVIDIA',  'RTX 4090',              9499.00, 'Placa de vídeo topo de linha para jogos em 4K e criação de conteúdo.'),
    ((SELECT id FROM categories WHERE name = 'GPU'), 'Radeon RX 7900 XTX',     'AMD',     'RX 7900 XTX',           5499.00, 'GPU flagship da AMD com 24 GB de VRAM para workloads gráficos e 4K.'),
    ((SELECT id FROM categories WHERE name = 'GPU'), 'GeForce RTX 4070 Ti Super','NVIDIA', 'RTX 4070 Ti Super',     4199.00, 'Opção com 16 GB de VRAM voltada para jogos em 1440p e 4K.'),
    ((SELECT id FROM categories WHERE name = 'CPU'), 'Core i9-14900K',          'Intel',   'i9-14900K',             2799.00, 'Processador Intel de alto desempenho com 24 núcleos híbridos.'),
    ((SELECT id FROM categories WHERE name = 'CPU'), 'Ryzen 9 7950X3D',         'AMD',     '7950X3D',               3299.00, 'Processador AMD com foco em jogos e cargas de trabalho pesadas.'),
    ((SELECT id FROM categories WHERE name = 'CPU'), 'Ryzen 7 7800X3D',         'AMD',     '7800X3D',               2399.00, 'CPU de 8 núcleos com grande cache voltada especialmente para jogos.'),
    ((SELECT id FROM categories WHERE name = 'RAM'), 'Vengeance RGB 32GB',      'Corsair', 'CMH32GX5M2B6000Z30',     899.00, 'Kit DDR5 de 32 GB para plataformas modernas.'),
    ((SELECT id FROM categories WHERE name = 'RAM'), 'Fury Beast 32GB',         'Kingston','KF560C36BBEAK2-32',      749.00, 'Memória DDR5 de 32 GB com perfil de alto desempenho.'),
    ((SELECT id FROM categories WHERE name = 'PSU'), 'RM1000x',                 'Corsair', 'RM1000x',               1199.00, 'Fonte modular de 1000 W com certificação de alta eficiência.'),
    ((SELECT id FROM categories WHERE name = 'PSU'), 'SuperNOVA 850 G6',        'EVGA',    '850 G6',                 899.00, 'Fonte modular de 850 W para sistemas de alto desempenho.'),
    ((SELECT id FROM categories WHERE name = 'Motherboard'), 'ROG Strix X670E-E',   'ASUS', 'X670E-E Gaming WiFi', 2499.00, 'Placa-mãe AM5 com DDR5, PCIe 5.0 e conectividade avançada.'),
    ((SELECT id FROM categories WHERE name = 'Motherboard'), 'MAG B650 Tomahawk',   'MSI',  'B650 Tomahawk WiFi',  1499.00, 'Placa-mãe AM5 equilibrada com DDR5 e Wi-Fi integrado.');

INSERT INTO specifications (component_id, spec_name, spec_value) VALUES
    ((SELECT id FROM components WHERE model = 'RTX 4090'),            'VRAM (GB)',       '24 GB'),
    ((SELECT id FROM components WHERE model = 'RTX 4090'),            'Tipo de Memória', 'GDDR6X'),
    ((SELECT id FROM components WHERE model = 'RTX 4090'),            'Clock Boost',     '2520 MHz'),
    ((SELECT id FROM components WHERE model = 'RTX 4090'),            'TDP',             '450 W'),
    ((SELECT id FROM components WHERE model = 'RTX 4090'),            'Barramento',      '384 bits'),

    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),         'VRAM (GB)',       '24 GB'),
    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),         'Tipo de Memória', 'GDDR6'),
    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),         'Clock Boost',     '2500 MHz'),
    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),         'TDP',             '355 W'),
    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),         'Barramento',      '384 bits'),

    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'),   'VRAM (GB)',       '16 GB'),
    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'),   'Tipo de Memória', 'GDDR6X'),
    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'),   'Clock Boost',     '2610 MHz'),
    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'),   'TDP',             '285 W'),
    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'),   'Barramento',      '256 bits'),

    ((SELECT id FROM components WHERE model = 'i9-14900K'),           'Núcleos',         '24 (8P + 16E)'),
    ((SELECT id FROM components WHERE model = 'i9-14900K'),           'Threads',         '32'),
    ((SELECT id FROM components WHERE model = 'i9-14900K'),           'Clock Boost',     '6.0 GHz'),
    ((SELECT id FROM components WHERE model = 'i9-14900K'),           'Cache L3',        '36 MB'),
    ((SELECT id FROM components WHERE model = 'i9-14900K'),           'TDP',             '125 W'),

    ((SELECT id FROM components WHERE model = '7950X3D'),             'Núcleos',         '16'),
    ((SELECT id FROM components WHERE model = '7950X3D'),             'Threads',         '32'),
    ((SELECT id FROM components WHERE model = '7950X3D'),             'Clock Boost',     '5.7 GHz'),
    ((SELECT id FROM components WHERE model = '7950X3D'),             'Cache L3',        '128 MB'),
    ((SELECT id FROM components WHERE model = '7950X3D'),             'TDP',             '120 W'),

    ((SELECT id FROM components WHERE model = '7800X3D'),             'Núcleos',         '8'),
    ((SELECT id FROM components WHERE model = '7800X3D'),             'Threads',         '16'),
    ((SELECT id FROM components WHERE model = '7800X3D'),             'Clock Boost',     '5.0 GHz'),
    ((SELECT id FROM components WHERE model = '7800X3D'),             'Cache L3',        '96 MB'),
    ((SELECT id FROM components WHERE model = '7800X3D'),             'TDP',             '120 W'),

    ((SELECT id FROM components WHERE model = 'CMH32GX5M2B6000Z30'),  'Capacidade',      '32 GB'),
    ((SELECT id FROM components WHERE model = 'CMH32GX5M2B6000Z30'),  'Tipo',            'DDR5'),
    ((SELECT id FROM components WHERE model = 'CMH32GX5M2B6000Z30'),  'Velocidade',      '6000 MHz'),
    ((SELECT id FROM components WHERE model = 'CMH32GX5M2B6000Z30'),  'Latência CL',     '30'),
    ((SELECT id FROM components WHERE model = 'CMH32GX5M2B6000Z30'),  'Voltagem',        '1.35 V'),

    ((SELECT id FROM components WHERE model = 'KF560C36BBEAK2-32'),   'Capacidade',      '32 GB'),
    ((SELECT id FROM components WHERE model = 'KF560C36BBEAK2-32'),   'Tipo',            'DDR5'),
    ((SELECT id FROM components WHERE model = 'KF560C36BBEAK2-32'),   'Velocidade',      '6000 MHz'),
    ((SELECT id FROM components WHERE model = 'KF560C36BBEAK2-32'),   'Latência CL',     '36'),
    ((SELECT id FROM components WHERE model = 'KF560C36BBEAK2-32'),   'Voltagem',        '1.35 V'),

    ((SELECT id FROM components WHERE model = 'RM1000x'),             'Potência',        '1000 W'),
    ((SELECT id FROM components WHERE model = 'RM1000x'),             'Certificação',    '80 Plus Gold'),
    ((SELECT id FROM components WHERE model = 'RM1000x'),             'Eficiência',      '90%'),
    ((SELECT id FROM components WHERE model = 'RM1000x'),             'Modular',         'Sim'),
    ((SELECT id FROM components WHERE model = 'RM1000x'),             'Garantia',        '10 anos'),

    ((SELECT id FROM components WHERE model = '850 G6'),              'Potência',        '850 W'),
    ((SELECT id FROM components WHERE model = '850 G6'),              'Certificação',    '80 Plus Gold'),
    ((SELECT id FROM components WHERE model = '850 G6'),              'Eficiência',      '90%'),
    ((SELECT id FROM components WHERE model = '850 G6'),              'Modular',         'Sim'),
    ((SELECT id FROM components WHERE model = '850 G6'),              'Garantia',        '10 anos'),

    ((SELECT id FROM components WHERE model = 'X670E-E Gaming WiFi'), 'Soquete',         'AM5'),
    ((SELECT id FROM components WHERE model = 'X670E-E Gaming WiFi'), 'Chipset',         'X670E'),
    ((SELECT id FROM components WHERE model = 'X670E-E Gaming WiFi'), 'Fator de Forma',  'ATX'),
    ((SELECT id FROM components WHERE model = 'X670E-E Gaming WiFi'), 'Slots de Memória','4'),
    ((SELECT id FROM components WHERE model = 'X670E-E Gaming WiFi'), 'Memória Máxima',  '192 GB'),

    ((SELECT id FROM components WHERE model = 'B650 Tomahawk WiFi'),  'Soquete',         'AM5'),
    ((SELECT id FROM components WHERE model = 'B650 Tomahawk WiFi'),  'Chipset',         'B650'),
    ((SELECT id FROM components WHERE model = 'B650 Tomahawk WiFi'),  'Fator de Forma',  'ATX'),
    ((SELECT id FROM components WHERE model = 'B650 Tomahawk WiFi'),  'Slots de Memória','4'),
    ((SELECT id FROM components WHERE model = 'B650 Tomahawk WiFi'),  'Memória Máxima',  '128 GB');

INSERT INTO performance_tests (component_id, test_name, test_result) VALUES
    ((SELECT id FROM components WHERE model = 'RTX 4090'),          'Cyberpunk 2077 4K Ultra', '98 FPS'),
    ((SELECT id FROM components WHERE model = 'RTX 4090'),          '3DMark Time Spy',         '25.000 pontos'),

    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),       'Cyberpunk 2077 4K Ultra', '80 FPS'),
    ((SELECT id FROM components WHERE model = 'RX 7900 XTX'),       '3DMark Time Spy',         '20.500 pontos'),

    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'), 'Cyberpunk 2077 4K Ultra', '65 FPS'),
    ((SELECT id FROM components WHERE model = 'RTX 4070 Ti Super'), '3DMark Time Spy',         '17.200 pontos'),

    ((SELECT id FROM components WHERE model = 'i9-14900K'),         'Cinebench R23',           '40.000 pontos'),
    ((SELECT id FROM components WHERE model = 'i9-14900K'),         'Geekbench',               '22.000 pontos'),

    ((SELECT id FROM components WHERE model = '7950X3D'),           'Cinebench R23',           '36.000 pontos'),
    ((SELECT id FROM components WHERE model = '7950X3D'),           'Geekbench',               '24.000 pontos'),

    ((SELECT id FROM components WHERE model = '7800X3D'),           'Cinebench R23',           '18.000 pontos'),
    ((SELECT id FROM components WHERE model = '7800X3D'),           'Geekbench',               '18.500 pontos');
