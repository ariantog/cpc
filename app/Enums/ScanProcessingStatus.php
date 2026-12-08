<?php

namespace App\Enums;

enum ScanProcessingStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Duplicate = 'duplicate';
    case UnknownTag = 'unknown_tag';
    case NoLiveEvent = 'no_live_event';
    case UnmappedReader = 'unmapped_reader';
    case OutOfOrder = 'out_of_order';
    case Ignored = 'ignored';
}