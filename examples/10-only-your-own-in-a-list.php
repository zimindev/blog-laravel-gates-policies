<?php

$posts = $request->user()->posts()->latest()->paginate();
