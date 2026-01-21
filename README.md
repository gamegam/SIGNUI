# SIGNUI

---

SignBlock UI API (Beta)

---

Difficulty: Easy Implementation
Type: Sign-based UI API for PocketMine-MP

---

Description

---

SignBlock is a lightweight API that allows developers to use **signs as UI input interfaces**.
Players can enter text through a sign, and the plugin can easily retrieve the input.

This project is currently in **Beta**, so bugs or unexpected behavior may occur.

---

Features

---

* Easy-to-use Sign UI creation
* Player-based input handling
* Supports line-based and text-based input
* Simple event-driven structure

---

API Usage

---

Create a sign UI for a player:

```php
SignBlock::getInstance()->SignCreate($player);
```

---

Event Example

---

```php
use signblock\event\SignInputEvent;

public function test(SignInputEvent $ev){
    $player = $ev->getPlayer();

    // Get full text as a string
    $text = $ev->getText();

    // Get text by line (array)
    $lines = $ev->getSign();

    // Send first line to player
    $player->sendMessage($lines[0]);
}
```

---

Notes

---

* This API is in **Beta testing**
* Errors or bugs may occur
* Please report issues on GitH
