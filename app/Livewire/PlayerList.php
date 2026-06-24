<?php

namespace App\Livewire;
use App\Models\Player;

use Livewire\Component;



class PlayerList extends Component
{
public string $name= '';

public string $jerseyNo= '';
public string $searchBar= '';
// public $filterPlayers=[];
public string $newJerseyNo='';
public $editingPlayerId=null;

public function addPlayer(){
    if(empty(trim($this->name))){
        return;
        }

        $duplicate=Player::where('jersey_no', $this->jerseyNo)->exists();
        if($duplicate){
            $this->addError('jerseyNo', 'This jersey number is already taken!');
            return;

        }

        

    Player::create([
        // 'id'=>uniqid(),
        'name'=>$this->name,
        'jersey_no'=>$this->jerseyNo,
        'done'=>false
   ]);

   $this->name= '';
   $this->jerseyNo='';
//    $this->search();

}

public function completedPlayer($playerId){
    $player=Player::find($playerId);
    $player->update(['done'=> !$player->done]);
    // $this->search();
}

public function deletePlayer($playerId){
    Player::destroy($playerId);
    
    // $this->search();
}





    
    



public function update($playerId){

$player=Player::find($playerId);
$this->newJerseyNo=$player->jersey_no;
 $this->editingPlayerId=$playerId;
}

public function save(){

$this->resetErrorBag();

$duplicate=Player::where('jersey_no', $this->newJerseyNo)
                  ->where('id', '!=', $this->editingPlayerId)
                  ->exists();

 if($duplicate){
    $this->addError('newJerseyNo','This jersey number is already taken!');
    return;
 }

//update jersey number

$player=Player::find($this->editingPlayerId);
// if($player){
//     $player->jersey_no=$this->newJerseyNo;
//     $player->save();
// }
$player->update(['jersey_no'=>$this->newJerseyNo]);


$this->editingPlayerId = null;
$this->newJerseyNo = '';
    
}

public function cancelEdit()
{
    $this->editingPlayerId = null;
    $this->newJerseyNo = '';
     
}

    public function render()
    {

    // Count rows directly in the database!
        $totalPlayers= Player::count();
        $signedPlayer=Player::where('done', true)->count();
        $notSigned=$totalPlayers - $signedPlayer;

        // --- SEARCH BAR ---
        // ELOQUENT MAGIC: The database does the filtering for us!
        // "Get all players. BUT, if searchBar has text, only get players whose name is LIKE that text."
         
        $filterPlayers=Player::when($this->searchBar, function($query){
            $query->where('name', 'like', '%' .$this->searchBar . '%');

        })->get();



        return view('livewire.player', [
            'totalPlayers'=>$totalPlayers,
            'signedPlayer'=>$signedPlayer,
            'notSigned'=>$notSigned,
            'filterPlayers'=>$filterPlayers
        ])->layout('layouts.public');
    }
}
