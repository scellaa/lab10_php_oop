
<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // Menambahkan field ke dalam form
    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $required = false,
        $default = ""
    ) {
        $allowed = [
            "text",
            "textarea",
            "select",
            "radio",
            "checkbox",
            "password",
            "date",
            "file"
        ];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "default" => $default
        ];
    }

    // Mengamankan output HTML
    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    // Menampilkan form
    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" enctype="multipart/form-data">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $required = $field["required"] ? " required" : "";
            $default = $field["default"];

            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';

            switch ($field["type"]) {

                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"'
                        . $required . '>'
                        . $this->e($default)
                        . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';

                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$default)
                            ? ' selected'
                            : '';

                        echo '<option value="' . $this->e($v) . '"'
                            . $selected . '>'
                            . $this->e($label)
                            . '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$default)
                            ? ' checked'
                            : '';

                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"'
                            . $checked . $required . '> '
                            . $this->e($label)
                            . '</label> ';
                    }
                    break;

                case "checkbox":
                    $first = true;

                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array($v, (array)$default, true)
                            ? ' checked'
                            : '';

                        $checkboxRequired = ($required && $first)
                            ? ' required'
                            : '';

                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"'
                            . $checked . $checkboxRequired . '> '
                            . $this->e($label)
                            . '</label> ';

                        $first = false;
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"'
                        . $required . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name
                        . '" value="' . $this->e($default) . '"'
                        . $required . '>';
                    break;
                case "file":
                    echo '<input type="file" name="' . $name . '"' . $required . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name
                        . '" value="' . $this->e($default) . '"'
                        . $required . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit)
            . '</button></td></tr>';

        echo '</table></form>';
    }
}
?>
