<?php

const DEFAULT_CHARSET = 'utf-8';
const DATE_DEFAULT_TIMEZONE = 'UTC';
const TIME_LIMIT = 60;
const MEMORY_LIMIT = '1024M';
const POST_MAX_SIZE = '200M';
const UPLOAD_MAX_FILESIZE = '100M';

const DEFAULT_LANGUAGE = 'en';
const SUPPORTED_LANGUAGES = ['', 'pl']; // '' for default language

const DEFAULT_DATABASE_CLASS = 'MyPDO';
const DEFAULT_DATABASE_NAME = 'mysql';

const AUTOLOAD_FILE = __DIR__ . '/../vendor/autoload.php';
