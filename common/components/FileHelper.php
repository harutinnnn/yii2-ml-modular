<?php

namespace common\components;

class FileHelper
{


    public static function getFileTypeIcon($type = '', $file)
    {

        switch ($type) {
            case 'jpg':
            case 'jpeg':
            case 'png':
                return $file;
            case 'pdf':
                return '/images/file-types/pdf.png';
            case 'doc':
            case 'docx':
                return '/images/file-types/docx.png';
            case 'xls':
            case 'xlsx':
                return '/images/file-types/xlsx.png';
        }
    }


    public static function fileType($file): string
    {
        $fileExpl = explode('.', $file);
        return end($fileExpl);
    }

    public static function isFileTypeImg($file)
    {
        $fileExpl = explode('.', $file);
        return end($fileExpl) === 'png' || end($fileExpl) === 'jpg' || end($fileExpl) === 'jpeg';

    }

    public static function getFileSizeMb($size): float
    {
        if ($size > 0) {
            return number_format($size / 1024 / 1024, 2);
        }
        return 0;
    }

}