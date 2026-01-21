<?php

namespace gamegam\SignUI\FakeBlock;

use gamegam\SignUI\Loader;
use pocketmine\block\VanillaBlocks;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\BlockActorDataPacket;
use pocketmine\network\mcpe\protocol\OpenSignPacket;
use pocketmine\network\mcpe\protocol\types\BlockPosition;
use pocketmine\network\mcpe\protocol\types\CacheableNbt;
use pocketmine\network\mcpe\protocol\UpdateBlockPacket;
use pocketmine\player\Player;
use pocketmine\scheduler\ClosureTask;
use pocketmine\utils\SingletonTrait;

class SignBlock
{

	use SingletonTrait;

	private array $pp = [];

	public function __construct()
	{
		self::setInstance($this);
	}

	public function SignCreate(Player $p,)
	{
		$pos = $p->getPosition();
		$x = $pos->getX();
		$y = $pos->getY();
		$z = $pos->getZ();
		$this->pp[$p->getName()] = [
			"x" => $x,
			"y" => $y,
			"z" => $z
		];
		$blockPos = new BlockPosition($x, $y, $z);
		$block = VanillaBlocks::OAK_SIGN();

		$blockTranslator = TypeConverter::getInstance()->getBlockTranslator();
		$networkId = $blockTranslator->internalIdToNetworkId($block->getStateId());

		$updateBlockPk = UpdateBlockPacket::create(
			$blockPos,
			$networkId,
			UpdateBlockPacket::FLAG_PRIORITY,
			UpdateBlockPacket::DATA_LAYER_NORMAL
		);
		$p->getNetworkSession()->sendDataPacket($updateBlockPk);
		$nbt = CompoundTag::create()
			->setString("id", "Sign")
			->setInt("x", $x)
			->setInt("y", $y)
			->setInt("z", $z)
			->setTag("FrontText", CompoundTag::create()
				->setString("Text", "")
				->setString("OwnerMSUID", "")
			);

		$blockActorPk = BlockActorDataPacket::create(
			$blockPos,
			new CacheableNbt($nbt)
		);
		$p->getNetworkSession()->sendDataPacket($blockActorPk);
		// 1초뒤 메시지를 출력함
		Loader::getInstance()->getScheduler()->scheduleDelayedTask(
			new ClosureTask(function() use ($p, $x, $y, $z){
				if($p->isOnline()){
					$pk = OpenSignPacket::create(new BlockPosition($x, $y, $z), true);
					$p->getNetworkSession()->sendDataPacket($pk);
				}
			}),
			10
		);
	}

	public function removeFakeSign(Player $player): void {

		$x = $this->pp[$player->getName()]["x"] ?? 0;
		$y = $this->pp[$player->getName()]["y"] ?? 0;
		$z = $this->pp[$player->getName()]["z"] ?? 0;

		$realBlock = $player->getWorld()->getBlockAt($x, $y, $z);
		$blockTranslator = TypeConverter::getInstance()->getBlockTranslator();
		$networkId = $blockTranslator->internalIdToNetworkId($realBlock->getStateId());

		$pk = UpdateBlockPacket::create(
			new BlockPosition($x, $y, $z),
			$networkId,
			UpdateBlockPacket::FLAG_PRIORITY,
			UpdateBlockPacket::DATA_LAYER_NORMAL
		);

		$player->getNetworkSession()->sendDataPacket($pk);
	}
}
