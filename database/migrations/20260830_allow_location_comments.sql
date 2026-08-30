-- A comment can belong directly to a location without belonging to an observation.
ALTER TABLE `comments`
    MODIFY `observation_id` int(11) NULL;
