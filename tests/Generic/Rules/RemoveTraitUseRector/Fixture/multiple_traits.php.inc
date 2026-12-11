<?php

use Foo\Bar\SomeTrait;

class SomeClass
{
    use SomeTrait, \Foo\Bar\OtherTrait;
    use \Foo\Bar\ThirdTrait;
}

?>
-----
<?php

use Foo\Bar\SomeTrait;

class SomeClass
{
    use \Foo\Bar\OtherTrait;
    use \Foo\Bar\ThirdTrait;
}

?>
