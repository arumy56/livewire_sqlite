<div>
    {{-- Very little is needed to make a happy life. - Marcus Aurelius --}}
    <div>
        <h2 style="font: size 2em; text-align: center;">List of Players you want to sign for your team</h2>
        <div style="padding: 15px;   text-align: center; ">
        <h3 style="margin: 0;">Total Squad</h3>
        <p style=" font-weight: bold; margin: 5px 0;">{{ $totalPlayers }}</p>
    </div>
    <div style="padding: 15px;  text-align: center; flex: 1;">
        <h3 style="margin: 0;">Signed</h3>
        <p style=" font-weight: bold; margin: 5px 0; color: green;">{{ $signedPlayer }}</p>
    </div>

    <div style="padding: 15px; border-radius: 8px; text-align: center; flex: 1;">
        <h3 style="margin: 0;">Not signed Players</h3>
        <p style=" font-weight: bold; margin: 5px 0; color: red;">{{ $notSigned }}</p>
    </div>







        <div><input type="text" wire:model.live="searchBar" placeholder="search players">

        <!-- <button wire:click="$refresh">Search</button> -->
        <!-- <button wire:click="$set('searchBar', ''); $refresh()">Clear</button> -->
         <button wire:click="$set('searchBar','')"> Clear</button>

    </div>
        <label >Enter the players name</label>
        <input type="text" wire:model="name"></div>
        <label >enter the playe's jersey number</label>
        <input type="text" wire:model="jerseyNo">
        @error('jerseyNo')
        <h2>  {{$message}} </h2>
          @enderror
  
        <div><button wire:click="addPlayer">Addplayer</button></div>
        <ul>
            @foreach ($filterPlayers as $player)

            <li wire:key="player.{{$player->id}}"> 
            @if($editingPlayerId == $player->id)

            <input type="text" wire:model="newJerseyNo">
            <button wire:click="save">Save</button>
            <button wire:click="cancelEdit">Cancel</button>


             @error('newJerseyNo')
                <span style="color: red;">{{ $message }}</span>
            @enderror

            @else

                {{$player->name}} {{ $player->jersey_no}}

                <button wire:click="update('{{$player->id}}')">Edit</button>
                <button wire:click="completedPlayer('{{$player->id}}')">
                     
                    <!-- {{$player['done'] ? 'Undo': 'Complete'}} -->
                    @if($player->done)
                     Not signed
                     @else
                      Signed
                      @endif
                </button>

                <button wire:click="deletePlayer('{{$player->id}}')">
                    Delete
                </button>
                @endif
             </li>
       @endforeach
        </ul>

      
</div>
