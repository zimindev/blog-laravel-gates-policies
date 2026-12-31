<?php

Gate::authorize('see-reports');           // no right: the 403 page
if (Gate::allows('see-reports')) { }
