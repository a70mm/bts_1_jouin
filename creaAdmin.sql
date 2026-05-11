
create table admin(
pseudo VARCHAR(20) not null,
pass VARCHAR(255) not null, 
nom VARCHAR(50) not null,
prenom VARCHAR(50) not null,
primary key(pseudo))  
ENGINE=InnoDB DEFAULT CHARSET='UTF8';

