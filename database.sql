CREATE TYPE type_plat AS ENUM (
    'ENTREE', 'PLAT_PRINCIPAL', 'DESSERT'
);

CREATE TYPE statut AS ENUM (
    'EN_ATTENTE', 'SERVIE'
);

ALTER TYPE type_plat RENAME TO type_plat_enum;
ALTER TYPE statut RENAME TO statut_enum;


CREATE TABLE commandes (
    id SERIAL PRIMARY KEY,
    nom_table VARCHAR(20),
    nom_plat VARCHAR(100),
    quantite INT,
    type_plat type_plat_enum,
    statut statut_enum DEFAULT 'EN_ATTENTE'
);