/*
Navicat MySQL Data Transfer

Source Server         : 192.168.0.219_3307
Source Server Version : 50720
Source Host           : 192.168.0.219:3307
Source Database       : db

Target Server Type    : MYSQL
Target Server Version : 50720
File Encoding         : 65001

Date: 2025-03-10 14:26:33
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for admin
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `role` int(10) unsigned DEFAULT '0' COMMENT '角色ID',
  `username` varchar(48) NOT NULL COMMENT '账户',
  `password` varchar(128) DEFAULT '' COMMENT '密码',
  `face` varchar(255) DEFAULT '',
  `name` varchar(20) DEFAULT '',
  `phone` varchar(30) DEFAULT '',
  `mail` varchar(40) DEFAULT '',
  `login_ip` varchar(20) DEFAULT '',
  `login_time` timestamp NULL DEFAULT '0000-00-00 00:00:00',
  `ctime` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` tinyint(4) DEFAULT '1' COMMENT '状态',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='管理账号';

-- ----------------------------
-- Records of admin
-- ----------------------------
INSERT INTO `admin` VALUES ('1', '1', 'admin', '$2y$10$4DcAAM1lSp7JmwXMbpBBPuRSM2mNhh/Fz61MUfw2LtSTgrB8vDE6C', '', 'admin', '', '2217839254@qq.com', '192.168.0.219', '2025-03-01 16:26:52', '2023-12-20 18:30:19', '1');

-- ----------------------------
-- Table structure for role
-- ----------------------------
DROP TABLE IF EXISTS `role`;
CREATE TABLE `role` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `rank_val` smallint(6) NOT NULL,
  `name` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `des` varchar(250) CHARACTER SET utf8 DEFAULT '',
  `purview` text CHARACTER SET utf8,
  `status` tinyint(4) DEFAULT '1',
  `ctime` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rank_val` (`rank_val`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='管理角色';

-- ----------------------------
-- Records of role
-- ----------------------------
INSERT INTO `role` VALUES ('1', '10', '系统管理员', '允许所有的操作（唯独不能操作Admin帐户）', '_all', '1', '2025-02-28 17:47:47');
