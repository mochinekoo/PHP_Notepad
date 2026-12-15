use notepad;
create database notepad;
create table user_account(
    id int auto_increment primary key
);
create table user_text (
    id int auto_increment primary key,
    user_name VARCHAR(255) not null,
    text_data LONGTEXT     not null
);
grant all privileges on notepad.* to 'test'@'localhost' with grant option;
flush privileges;
INSERT INTO user_text (user_name, text_data) VALUES ('mochinekoo', 'あああ');
