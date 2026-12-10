<?php

class SomeClass
{
    use \Foo\Bar\SomeTrait;
}

?>
-----
<?php

class SomeClass
{
}

?>
