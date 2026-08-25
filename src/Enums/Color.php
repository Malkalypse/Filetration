<?php
namespace Enums;

enum Color: string {
	case GRAY    = "\033[90m";
	case RED     = "\033[31m";
	case ORANGE  = "\033[38;5;208m";
	case YELLOW  = "\033[38;5;226m";
	case GREEN   = "\033[32m";
	case BLUE    = "\033[34m";
	case PURPLE  = "\033[35m";
	case WHITE   = "\033[1;37m";
	case CYAN    = "\033[96m";
	case DEFAULT = "\033[0m";

	public function apply( string $text ): string {
		return $this->value . $text . self::DEFAULT->value;
	}
}