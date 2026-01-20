<?php

include_once($_SERVER['NFSN_SITE_ROOT'] . 'protected/icals/ical.inc');

$flagPrefix = "\u{1F1FA}\u{1F1F8}\u{0020} Display Flag: "; // US Flag Emoji

/*
 * Dates as per United States Flag Code §6
 * https://www.legion.org/flag/code
 */
$dayFns = [
   function ($calendar, $year) {
      /*
       * January 1st
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'New Year\'s Day',
         '',
         new iCalDate(strtotime("January 1 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 3rd Monday of January
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Martin Luther King Jr. Day',
         '',
         new iCalDate(strtotime("Monday January $year + 2 weeks")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * January 20th of every 4th year, unless that's sunday... then 21st
       */
      if ($year % 4 != 1) {
         // Not inauguration year
         return;
      }

      $date = new DateTime("@" . strtotime("January 20 $year"));
      if ($date->format('w') == 0) {
         // Move to Monday
         $date->add(DateInterval::createFromDateString('1 day'));
      }

      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Inauguration Day',
         '',
         new iCalDate($date->getTimestamp()),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * February 12
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Lincoln\'s Birthday',
         '',
         new iCalDate(strtotime("February 12 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 3rd Monday of February
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'President\'s Day',
         '',
         new iCalDate(strtotime("Monday February $year + 2 weeks")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * March 29
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'National Vietnam War Veterans Day',
         '',
         new iCalDate(strtotime("March 29 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * Complicated... based on full moon, etc. That's why PHP has a
       * built-in method
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Easter Sunday',
         '',
         new iCalDate(easter_date($year)),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 2nd Sunday of May
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Mother\'s Day',
         '',
         new iCalDate(strtotime("Sunday May $year + 1 week")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 3rd Saturday of May
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Armed Force\'s Day',
         '',
         new iCalDate(strtotime("Saturday May $year + 2 weeks")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * Last Monday of May
       */
      $date = new DateTime("@" . strtotime("May 31 $year"));
      while ($date->format('w') != 1) {
         $date->sub(DateInterval::createFromDateString('1 day'));
      }

      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Memorial Day',
         'Half-Staff until Noon',
         new iCalDate($date->getTimestamp()),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * June 14
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Flag Day',
         '',
         new iCalDate(strtotime("June 14 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 3rd Sunday of June
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Father\'s Day',
         '',
         new iCalDate(strtotime("Sunday June $year + 2 weeks")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * July 4
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Independence Day',
         '',
         new iCalDate(strtotime("July 4 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * July 27
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'National Korean War Veterans Armistice Day',
         '',
         new iCalDate(strtotime("July 27 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 1st Monday of September
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Labor Day',
         '',
         new iCalDate(strtotime("Monday September $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * September 17
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Constitution Day',
         '',
         new iCalDate(strtotime("September 17 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 2nd Monday of October
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Columbus Day',
         '',
         new iCalDate(strtotime("Monday October $year + 1 week")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * October 27
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Navy Day',
         '',
         new iCalDate(strtotime("October 27 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * November 11
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Vetrans Day',
         '',
         new iCalDate(strtotime("November 11 $year")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * 4th Thursday of November
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Thanksgiving',
         '',
         new iCalDate(strtotime("Thursday November $year + 3 weeks")),
         null,
         null
      );
   },

   function ($calendar, $year) {
      /*
       * December 25
       */
      $calendar->AddEvent(
         $GLOBALS['flagPrefix'] . 'Christmas',
         '',
         new iCalDate(strtotime("December 25 $year")),
         null,
         null
      );
   },

];

$cal = new iCal("US Flag Display Days");
for ($i = -1; $i <= 1; $i++) {
   $year = date('Y') + $i;
   foreach ($dayFns as &$fn) {
      $fn($cal, $year);
   }
}

iCal::HttpHeaders();
echo $cal;
