ALTER TABLE users ADD COLUMN reset_token varchar(255) DEFAULT NULL;
ALTER TABLE users ADD COLUMN reset_expires integer DEFAULT NULL;