<?php

namespace Kasparsb\Ui;

/**
 * HTML maxlength/minlength attributes
 *
 * According to the HTML spec the value must be a valid non-negative
 * integer (a string consisting of ASCII digits only). Any other value
 * is ignored by browsers, so here it is normalized to null and the
 * attribute is not rendered at all.
 *
 * The component must have $maxLength and $minLength properties
 * (usually constructor promoted) and call setLengthLimits()
 * from its constructor.
 */
trait ComponentWithLengthLimits
{
    public function setLengthLimits(): void
    {
        $this->maxLength = $this->normalizeLengthLimit($this->maxLength);
        $this->minLength = $this->normalizeLengthLimit($this->minLength);
    }

    protected function normalizeLengthLimit($value): ?int
    {
        if ($value === null || $value === '' || $value === false) {
            return null;
        }

        if (is_int($value)) {
            return $value >= 0 ? $value : null;
        }

        // Spec: valid non-negative integer = ASCII digits only
        if (is_string($value) && preg_match('/^\d+$/', $value)) {
            return (int)$value;
        }

        // Anything else (negative, float, "abc", bool, ...) is ignored
        return null;
    }
}