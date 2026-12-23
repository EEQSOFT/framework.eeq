<?php

if (
    version_compare($settingsData['settings_version'], '0.1.0', '>=')
    && version_compare($settingsData['settings_version'], '1.0.0', '<')
) {
    if ($sr->setSettingsVersion('1.0.0')) {
        $settingsData['settings_version'] = '1.0.0';
    }
}

if (
    version_compare($settingsData['settings_version'], '1.0.0', '>=')
    && version_compare($settingsData['settings_version'], '1.1.0', '<')
) {
    if ($sr->setSettingsVersion('1.1.0')) {
        $settingsData['settings_version'] = '1.1.0';

        $db->prepare(
            "SELECT COUNT(*)
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'user'
                AND COLUMN_NAME = 'user_ip_loged'"
        );

        $db->execute();

        $exists = (bool) $db->fetchColumn();

        if ($exists) {
            $db->prepare(
                "ALTER TABLE `user`
                CHANGE `user_ip_loged` `user_ip_logged` VARCHAR(15) NOT NULL DEFAULT ''"
            )->execute();
        }

        $db->prepare(
            "SELECT COUNT(*)
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'user'
                AND COLUMN_NAME = 'user_date_loged'"
        );

        $db->execute();

        $exists = (bool) $db->fetchColumn();

        if ($exists) {
            $db->prepare(
                "ALTER TABLE `user`
                CHANGE `user_date_loged` `user_date_logged` DATETIME NOT NULL DEFAULT '1970-01-01 00:00:00'"
            )->execute();
        }
    }
}

if (
    version_compare($settingsData['settings_version'], '1.1.0', '>=')
    && version_compare($settingsData['settings_version'], '1.2.0', '<')
) {
    if ($sr->setSettingsVersion('1.2.0')) {
        $settingsData['settings_version'] = '1.2.0';
    }
}
