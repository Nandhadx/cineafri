<?php

namespace App\Helpers;

use App\Models\Footer;
use Illuminate\Support\Facades\DB;

class Helper
{
    public static function skill($skill_id)
    {
        if (! empty($skill_id)) {
            $skill = DB::table('skill_set_individual')->where('id', $skill_id)->first();

            return $skill->skills;
        } else {
            return null;
        }
    }

    public static function haveOhterSkillField()
    {
        $skill = DB::table('skill_set_individual')->where('skills', 'like', '%other%')->first();

        return $skill->id;
    }

    public static function service($service_id)
    {
        $service = DB::table('service_set_corporate')->where('id', $service_id)->first();

        return $service->services;
    }

    public static function country($country_id)
    {
        $country = DB::table('collection_countries')->where('id', $country_id)->first();

        return $country->country;
    }

    public static function projectType($project)
    {
        switch ($project) {
            case '1':
                return 'Paid';
                break;

            case '2':
                return 'Deferred';
                break;

            case '3':
                return 'Profit Share';
                break;

            case '4':
                return 'Low-Pay';
                break;

            case '5':
                return 'Expenses Only';
                break;

            default:
                return 'N/A';
                break;
        }
    }

    public static function noticeCategory($category)
    {
        switch ($category) {
            case '1':
                return 'Collaboration';
                break;
            case '2':
                return 'Competitions';
                break;
            case '3':
                return 'Courses';
                break;
            case '4':
                return 'Festivals';
                break;
            case '5':
                return 'For Sale &amp; Wanted';
                break;
            case '6':
                return 'MasterClasses';
                break;
            case '7':
                return 'Opportunities';
                break;
            case '8':
                return 'Outreach/Charity';
                break;
            case '9':
                return 'Premieres';
                break;
            case '10':
                return 'Screenings';
                break;
            case '11':
                return 'Workshop';
                break;
            default:
                return 'N/A';
                break;
        }
    }

    public static function duration($duration)
    {
        switch ($duration) {
            case '1':
                return 'One Off';
                break;

            case '2':
                return 'On-going';
                break;

            case '3':
                return 'Permanent';
                break;

            case '4':
                return 'Part-Time';
                break;

            default:
                return 'N/A';
                break;
        }
    }

    public static function videoType($type)
    {
        $videoType = DB::table('collection_video_types')->where('id', $type)->first();

        return $videoType->typeName;
    }

    public static function communityCategory($category)
    {
        switch ($category) {
            case '1':
                return 'Advice Lounge';
                break;

            case '2':
                return 'Discourse';
                break;

            default:
                return 'N/A';
                break;
        }
    }

    public static function isVideoFromYT($url)
    {
        return (bool) preg_match("/^((?:https?:)?\/\/)?((?:www|m)\.)?((?:youtube\.com|youtu.be))(\/(?:[\w\-]+\?v=|embed\/|v\/)?)([\w\-]+)(\S+)?$/", $url);
    }

    public static function isVideoFromVimeo($url)
    {
        return (bool) preg_match("/(?:http|https)?:?\/?\/?(?:www\.|player\.)?vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|video\/|)(\d+)(?:|\/\?)/", $url);
    }

    public static function footerContent()
    {
        return Footer::where('id', 1)->first();
    }
}
