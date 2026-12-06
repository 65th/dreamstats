-- When aiming for postgresql - replace id INTEGER with SERIAL
CREATE TABLE
  player (
    id INTEGER PRIMARY KEY NOT NULL,
    nickname VARCHAR(20) NOT NULL,
    race VARCHAR NOT NULL,
    country VARCHAR(2) NOT NULL,
    is_from_dreams BOOLEAN DEFAULT FALSE NOT NULL
  );

CREATE UNIQUE INDEX player_nickname_uindex ON player (nickname);

CREATE TABLE
  event (
    id INTEGER PRIMARY KEY NOT NULL,
    name VARCHAR(100) NOT NULL,
    date DATE NOT NULL
  );

CREATE UNIQUE INDEX event_name_uindex ON event (name);

CREATE TABLE
  solo_match (
    id INTEGER PRIMARY KEY NOT NULL,
    player_id INT NOT NULL,
    enemy_id INT NOT NULL,
    player_wins INT NOT NULL,
    enemy_wins INT NOT NULL,
    event_id INT NOT NULL,
    CONSTRAINT solo_match__player_fk1 FOREIGN KEY (player_id) REFERENCES player (id),
    CONSTRAINT solo_match__enemy_fk FOREIGN KEY (enemy_id) REFERENCES player (id),
    CONSTRAINT solo_match__event_fk FOREIGN KEY (event_id) REFERENCES event (id)
  );

CREATE UNIQUE INDEX solo_match_id_uindex ON solo_match (id);

CREATE TABLE
  at_match (
    id INTEGER NOT NULL,
    event_id integer NOT NULL,
    player1_id integer NOT NULL,
    player2_id integer NOT NULL,
    opponent1_id integer NOT NULL,
    opponent2_id integer NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT atm_p1_fk FOREIGN KEY (player1_id) REFERENCES player (id) MATCH SIMPLE ON UPDATE NO ACTION ON DELETE NO ACTION,
    CONSTRAINT atm_p2_fk FOREIGN KEY (player2_id) REFERENCES player (id) MATCH SIMPLE ON UPDATE NO ACTION ON DELETE NO ACTION,
    CONSTRAINT atm_o1_fk FOREIGN KEY (opponent1_id) REFERENCES player (id) MATCH SIMPLE ON UPDATE NO ACTION ON DELETE NO ACTION,
    CONSTRAINT atm_o2_fk FOREIGN KEY (opponent2_id) REFERENCES player (id) MATCH SIMPLE ON UPDATE NO ACTION ON DELETE NO ACTION,
    CONSTRAINT atm_event_fk FOREIGN KEY (event_id) REFERENCES event (id) MATCH SIMPLE ON UPDATE NO ACTION ON DELETE NO ACTION
  );

CREATE TABLE
  at_game (
    id INTEGER NOT NULL,
    player1_race character varying NOT NULL,
    player2_race character varying NOT NULL,
    opponent1_race character varying NOT NULL,
    opponent2_race character varying NOT NULL,
    map character varying NOT NULL,
    win boolean NOT NULL,
    at_match_id integer,
    PRIMARY KEY (id),
    CONSTRAINT at_match_fk FOREIGN KEY (at_match_id) REFERENCES at_match (id) MATCH SIMPLE ON UPDATE NO ACTION ON DELETE NO ACTION
  );