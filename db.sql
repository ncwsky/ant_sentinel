/*
Navicat SQLite Data Transfer

Source Server         : ant
Source Server Version : 30808
Source Host           : :0

Target Server Type    : SQLite
Target Server Version : 30808
File Encoding         : 65001

Date: 2025-07-27 15:13:01
*/

PRAGMA foreign_keys = OFF;

-- ----------------------------
-- Table structure for admin
-- ----------------------------
DROP TABLE IF EXISTS "main"."admin";
CREATE TABLE "admin" (
"id"  INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
"role"  INTEGER,
"username"  TEXT(48) NOT NULL,
"password"  TEXT(128),
"face"  TEXT(255),
"name"  TEXT(20),
"phone"  TEXT(30),
"mail"  TEXT(40),
"login_ip"  TEXT(20),
"login_time"  TEXT,
"ctime"  TEXT,
"status"  INTEGER
);

-- ----------------------------
-- Records of admin
-- ----------------------------
INSERT INTO "main"."admin" VALUES (1, 1, 'admin', '$2y$10$4DcAAM1lSp7JmwXMbpBBPuRSM2mNhh/Fz61MUfw2LtSTgrB8vDE6C', '', 'admin', 18523055137, '2217839254@qq.com', '192.168.0.219', '2025-07-25 18:29:50', '2023-12-20 18:30:19', 1);

-- ----------------------------
-- Table structure for task
-- ----------------------------
DROP TABLE IF EXISTS "main"."task";
CREATE TABLE "task" (
"id"  INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
"nongli"  INTEGER DEFAULT 0,
"is_rand"  INTEGER DEFAULT 0,
"timer_type"  TEXT(12) NOT NULL,
"timer"  TEXT(128) NOT NULL,
"type"  TEXT(24) NOT NULL,
"week"  TEXT(32) DEFAULT '',
"month"  TEXT(32) DEFAULT '',
"day"  TEXT(32) DEFAULT '',
"hour"  TEXT(32) DEFAULT '',
"min"  TEXT(32) DEFAULT '',
"sec"  TEXT(32) DEFAULT '',
"name"  TEXT(64) NOT NULL,
"json"  TEXT NOT NULL,
"last_res"  TEXT DEFAULT '',
"last_status"  INTEGER DEFAULT 1,
"last_time"  INTEGER DEFAULT 0,
"next_time"  INTEGER DEFAULT 0,
"status"  INTEGER DEFAULT 1,
"ctime"  INTEGER NOT NULL
);

-- ----------------------------
-- Records of task
-- ----------------------------

-- ----------------------------
-- Table structure for task_log
-- ----------------------------
DROP TABLE IF EXISTS "main"."task_log";
CREATE TABLE "task_log" (
"id"  INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
"task_id"  INTEGER NOT NULL,
"name"  TEXT(64),
"content"  TEXT,
"status"  INTEGER,
"ctime"  INTEGER
);

-- ----------------------------
-- Records of task_log
-- ----------------------------

-- ----------------------------
-- Table structure for role
-- ----------------------------
DROP TABLE IF EXISTS "main"."role";
CREATE TABLE "role" (
"id"  INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
"rank"  INTEGER NOT NULL,
"name"  TEXT(30),
"des"  TEXT(250),
"purview"  TEXT,
"status"  INTEGER,
"ctime"  TEXT
);

-- ----------------------------
-- Records of role
-- ----------------------------
INSERT INTO "main"."role" VALUES (1, 10, '系统管理员', '允许所有的操作（唯独不能操作Admin帐户）', '_all', 1, '2025-02-28 17:47:47');
INSERT INTO "main"."role" VALUES (2, 20, '运营管理', '', 'admin/index;admin/user;admin/status;menu,!menu/del;index/index', 1, '2025-03-01 16:34:11');


-- ----------------------------
-- Indexes structure for table admin
-- ----------------------------
CREATE UNIQUE INDEX "main"."username"
ON "admin" ("username" ASC);

-- ----------------------------
-- Indexes structure for table task_log
-- ----------------------------
CREATE INDEX "main"."task_id"
ON "task_log" ("task_id" ASC, "ctime" ASC);
CREATE INDEX "main"."ctime"
ON "task_log" ("ctime" ASC);

-- ----------------------------
-- Indexes structure for table role
-- ----------------------------
CREATE UNIQUE INDEX "main"."rank"
ON "role" ("rank" ASC);
