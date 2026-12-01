
create table users(
id integer not null primary key autoincrement,
login varchar(200) not null unique,
pwd varchar(200) not null,
isadmin boolean not null default 0
);

create table cracks(
id integer not null primary key autoincrement,
content text not null,
owner int not null,
datesend int not null
);

create table votes(
crack integer not null,
voter integer not null,
val integer not null
);

insert into users (login, pwd, isadmin)
values('admin', '$2y$10$G/1RyWBFffVP7YP7hfKQM.O75c.MrZpvJFQNRKM7GPZYGOJoERj72', 1);
