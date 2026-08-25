<?php

namespace Debug\Json;

class JsonUtils {

  /** Format JSON in a human-readable way
   * @param mixed $value Value to format
   * @return string Formatted JSON
   */
  public static function pretty( $value ) {
    return json_encode( $value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
  }
}
