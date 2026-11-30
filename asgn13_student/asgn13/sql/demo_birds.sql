-- Optional: run only in an empty TEST database after reference_schema.sql.
INSERT INTO birds (common_name, scientific_name, family_name, primary_habitat, seasonal_status, description) VALUES
('Northern Cardinal','Cardinalis cardinalis','Cardinalidae','Woodland edges','Year-round','A familiar red songbird.'),
('Eastern Bluebird','Sialia sialis','Turdidae','Open woodland','Year-round','A cavity-nesting bird.'),
('Pileated Woodpecker','Dryocopus pileatus','Picidae','Mature forest','Year-round','A large forest woodpecker.');
