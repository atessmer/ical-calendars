<?php
   abstract class iCalTimeBase {
      abstract protected function _toString();

      function __toString() {
         return $this->_toString();
      }
   }

   class iCalDate extends iCalTimeBase {
      public $timestamp;
      const DATEFMT = 'Ymd';

      function __construct($timestamp) {
         $this->timestamp = $timestamp;
      }

      protected function _toString() {
         return "VALUE=DATE:" . date(self::DATEFMT, $this->timestamp);
      }
   }

   class iCalDateTime extends iCalTimeBase{
      public $timestamp;
      public $tzid;
      const DATEFMT = 'Ymd\THis';

      /*
       * tzid: 'America/Chicago'
       */
      function __construct($timestamp, $tzid=null) {
         $this->timestamp = $timestamp;
         $this->tzid = $tzid;
      }

      protected function _toString() {
         return ($this->tzid ? 'TZID=' . $this->tzid . ':' : '') .
                date(self::DATEFMT, $this->timestamp);
      }
   }

   class iCal {
      public $name;
      private $prodid;
      private $events = [];
      const ICAL_VERSION = '2.0';

      static function HttpHeaders() {
         header('Content-type: text/calendar; charset=utf-8');
         header('Content-Disposition: attachment');
      }

      function __construct($name, $prodid="-//Tessmer//iCal Writer//EN") {
         $this->name = $name;
         $this->prodid = $prodid;
      }

      function AddEvent($title, $description, $start, $end, $location) {
         array_push($this->events,
                    [
                        'title' => $title,
                        'description' => $description,
                        'start' => $start,
                        'end' => $end,
                        'location' => $location,
                    ]
         );
      }

      function escapeString($string) {
         return preg_replace('/([\,;])/','\\\$1', $string);
      }

      function __toString() {
         $eol = "\r\n";

         $output  = "BEGIN:VCALENDAR" . $eol;
         $output .= "METHOD:PUBLISH" . $eol;
         $output .= "VERSION:" . self::ICAL_VERSION . $eol;
         $output .= "PRODID:" . $this->prodid . $eol;
         $output .= "X-WR-CALNAME:" . $this->escapeString($this->name) . $eol;
         $output .= "CALSCALE:GREGORIAN" . $eol;

         foreach ($this->events as $idx=>$event) {
            $output .= "BEGIN:VEVENT" . $eol;
            $output .= "DTSTAMP:" . new iCalDateTime(null) . $eol;
            //$output .= "UID:" . preg_replace("/[^A-Za-z0-9]/", '', $this->name) . '_' . $idx . $eol;
            $output .= "SUMMARY:" . $this->escapeString($event['title']) . $eol;
            if ($event['description'] != null) {
               $output .= "DESCRIPTION:" . $this->escapeString($event['description']) . $eol;
            }
            if ($event['location'] != null) {
               $output .= "LOCATION:" . $this->escapeString($event['location']) . $eol;
            }
            $output .= "DTSTART;" . $event['start'] . $eol;
            if ($event['end'] != null) {
               $output .= "DTEND;" . $event['end'] . $eol;
            }
            $output .= "END:VEVENT" . $eol;
         }

         $output .= "END:VCALENDAR" . $eol;

         return $output;
      }
   }
