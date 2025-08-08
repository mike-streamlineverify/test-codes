<?php

function getIndexMapping(array $arr, $nestedKeys)
{
    $elementIdxMapping = [];

    foreach ($arr as $idx => $el) {
        $nestedKeysCopy = $nestedKeys;
        
        $lastKey = array_pop($nestedKeysCopy);

        $temp = &$elementIdxMapping;

        foreach ($nestedKeysCopy as $nestedKey) {
            $keyVal = $el[$nestedKey];

            $temp[$keyVal] = [];

            $temp = &$temp[$keyVal];
        }

        $temp[$el[$lastKey]] = $idx;
    }

    return $elementIdxMapping;
}


function testing()
{
    $sampleArr = [
        [
            'exclusion_list_id' => 1,
            'hash' => 'somebinaryhash'
        ],
        [
            'exclusion_list_id' => 2,
            'hash' => 'somebinaryhashagain'
        ]
    ];

    $result = getIndexMapping($sampleArr, ['exclusion_list_id', 'hash']);

    print_r($result);
}

testing();