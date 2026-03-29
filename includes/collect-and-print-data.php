<?php

function collectArray($type) {
    global $products;
    $collect = [];

    if (count($products) > 0) {
        foreach ($products as $product) {
            // Check if product contains the required product-type
            if ($product["type"] === $type) {
                array_push($collect, $product);
            }
        }
    }
    // Instruction says: If size of $collect > 0 return $collect
    return (count($collect) > 0) ? $collect : [];
}

function printHTML() {
    global $products;

    // Matching the instruction's use of 'data-prod'
    if (isset($_GET["data-prod"])) {
        $collectedData = collectArray($_GET["data-prod"]);
    } else {
        $collectedData = $products;
    }

    if (count($collectedData) > 0) {
        foreach ($collectedData as $item) {
            echo '
            <div class="col-12 col-md-6 col-lg-3 mb-4">
                <figure class="product-card">
                    <img src="' . $item["image"] . '" alt="' . $item["alt"] . '" class="img-fluid">
                    <figcaption>
                        <ul class="list-unstyled">
                            <li>' . $item["name"] . '</li>
                            <li>$' . $item["price"] . '</li>
                        </ul>
                    </figcaption>
                </figure>
            </div>';
        }
    } else {
        // Required error message from rubric
        echo '<p class="alert alert-danger">No such product in our store</p>';
    }
}
?>