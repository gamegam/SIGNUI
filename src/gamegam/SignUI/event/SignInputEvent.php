<?php

namespace gamegam\SignUI\event;

use pocketmine\event\Event;
use pocketmine\player\Player;

class SignInputEvent extends Event {

	private Player $p;
	private string $text;

	public function __construct(Player $p, string $text) {
		$this->p = $p;
		$this->text = $text;
	}

	public function getPlayer(): Player {
		return $this->p;
	}

	public function getText(): string {
		return $this->text;
	}

	public function getSign(): array {
		return explode("\n", $this->text);
	}

	public function getLine(): int {
		return substr_count($this->text, "\n") + 1;
	}
}
