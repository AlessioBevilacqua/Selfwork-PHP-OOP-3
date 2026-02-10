<?php

class vertebrate{
    public function __construct(){
        $this->stampaVertebrate();
    }
    
    protected function stampaVertebrate(){
        echo "Sono un animale vertebrato.\n";
    }
}

class coldBlood extends vertebrate{
    public function __construct(){
        parent::__construct();
        $this->stampaColdBlood();
    }
    
    protected function stampaColdBlood(){
        echo "Sono un animale a sangue freddo.\n";
    }
}

class warmBlood extends vertebrate{
    public function __construct(){
        parent::__construct();
        $this->stampaWarmBlood();
    }
    
    protected function stampaWarmBlood(){
        echo "Sono un animale a sangue caldo.\n";
    }
}

class mammal extends warmBlood{
    public function __construct(){
        parent::__construct();
        $this->stampaMammal();
    }
    
    protected function stampaMammal(){
        echo "Sono un mammifero.\n";
    }
}

class birds extends warmBlood{
    public function __construct(){
        parent::__construct();
        $this->stampaBirds();
    }
    
    protected function stampaBirds(){
        echo "Sono un uccello.\n";
    }
}

class fish extends coldBlood{
    public function __construct(){
        parent::__construct();
        $this->stampaFish();
    }
    
    protected function stampaFish(){
        echo "Splash!\n";
    }
}

class reptiles extends coldBlood{
    public function __construct(){
        parent::__construct();
        $this->stampaReptiles();
    }
    
    protected function stampaReptiles(){
        echo "Sono un rettile.\n";
    }
}

class amphibians extends coldBlood{
    public function __construct(){
        parent::__construct();
        $this->stampaAmphibians();
    }
    
    protected function stampaAmphibians(){
        echo "Sono un anfibio.\n";
    }
}

$magikarp = new fish();
