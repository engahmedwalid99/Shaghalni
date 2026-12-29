<?php

namespace App\Enums;

enum MediaStatus: string
{
    case PendingUpload = 'pending_upload';
    case Uploaded = 'uploaded';
    case Processing = 'processing';
    case Verified = 'verified';
    case Rejected = 'rejected';
    case Deleted = 'deleted';
}
